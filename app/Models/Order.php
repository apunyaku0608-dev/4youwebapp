<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS = [
        'menunggu_bayar' => 'Menunggu pembayaran',
        'dibayar' => 'Menunggu kantin',
        'disiapkan' => 'Disiapkan',
        'siap_antar' => 'Menunggu kurir',
        'diantar' => 'Diantar',
        'tiba' => 'Siap diambil',
        'selesai' => 'Selesai',
        'batal' => 'Dibatalkan',
    ];

    public const AKTIF = ['dibayar', 'disiapkan', 'siap_antar', 'diantar', 'tiba'];

    protected $fillable = [
        'kode', 'user_id', 'kurir_id', 'titik_kumpul_id', 'jam_ambil', 'subtotal', 'biaya_layanan',
        'diskon', 'total', 'voucher', 'metode_bayar', 'status', 'expires_at', 'paid_at',
        'diantar_at', 'tiba_at', 'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'diantar_at' => 'datetime',
            'tiba_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'kode';
    }

    public static function kodeBaru(): string
    {
        do {
            $kode = '4Y-'.random_int(1000, 9999);
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kurir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }

    public function titik(): BelongsTo
    {
        return $this->belongsTo(TitikKumpul::class, 'titik_kumpul_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    /** 0 = disiapkan, 1 = diantar, 2 = tiba (untuk progress 3 titik seperti desain). */
    public function getStepAttribute(): int
    {
        return match ($this->status) {
            'diantar' => 1,
            'tiba', 'selesai' => 2,
            default => 0,
        };
    }

    public function getKantinNamaAttribute(): string
    {
        return $this->items->pluck('kantin.nama')->filter()->unique()->implode(' & ');
    }

    /** Batalkan otomatis bila lewat batas bayar. */
    public function cekKedaluwarsa(): void
    {
        if ($this->status === 'menunggu_bayar' && $this->expires_at && $this->expires_at->isPast()) {
            $this->update(['status' => 'batal']);
        }
    }

    /** Perbarui status pesanan berdasarkan status item dari semua kantin. */
    public function sinkronStatusKantin(): void
    {
        if (! in_array($this->status, ['dibayar', 'disiapkan'], true)) {
            return;
        }
        $items = $this->items()->get();
        if ($items->every(fn ($i) => $i->status === 'siap')) {
            $this->update(['status' => 'siap_antar']);
        } elseif ($items->contains(fn ($i) => $i->status !== 'menunggu')) {
            $this->update(['status' => 'disiapkan']);
        }
    }

    /** Kode QR tiruan (demo) sebagai SVG, deterministik dari kode pesanan. */
    public function qrSvg(): string
    {
        $n = 25;
        $seed = crc32($this->kode.$this->total);
        $rects = '';
        for ($y = 0; $y < $n; $y++) {
            for ($x = 0; $x < $n; $x++) {
                $finder = ($x < 8 && $y < 8) || ($x > 16 && $y < 8) || ($x < 8 && $y > 16);
                $tengah = $x > 9 && $x < 15 && $y > 9 && $y < 15;
                if ($finder || $tengah) {
                    continue;
                }
                $seed = ($seed * 1103515245 + 12345) & 0x7fffffff;
                if (($seed >> 16) % 100 > 50) {
                    $rects .= "<rect x=\"$x\" y=\"$y\" width=\"1\" height=\"1\"/>";
                }
            }
        }
        $finder = fn ($x, $y) => "<rect x=\"$x\" y=\"$y\" width=\"7\" height=\"7\" fill=\"#1B1F3B\"/><rect x=\"".($x + 1)."\" y=\"".($y + 1)."\" width=\"5\" height=\"5\" fill=\"#fff\"/><rect x=\"".($x + 2)."\" y=\"".($y + 2)."\" width=\"3\" height=\"3\" fill=\"#1B1F3B\"/>";

        return '<svg class="qr-svg" viewBox="0 0 25 25" shape-rendering="crispEdges" role="img" aria-label="Kode QR demo">'
            .'<g fill="#1B1F3B">'.$rects.'</g>'.$finder(0, 0).$finder(18, 0).$finder(0, 18)
            .'<rect x="10" y="10" width="5" height="5" rx="1" fill="#E8743B"/>'
            .'<text x="12.5" y="14" font-size="4.2" font-weight="800" text-anchor="middle" fill="#fff" font-family="Poppins,sans-serif">4</text></svg>';
    }
}
