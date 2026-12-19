<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Banner extends Model
{
    protected $fillable = ['kantin_id', 'judul', 'subjudul', 'label', 'warna_dari', 'warna_ke', 'ikon', 'gambar', 'tautan', 'aktif', 'urutan', 'status', 'durasi_bulan', 'catatan', 'alasan_tolak', 'berakhir_at'];

    public const STATUS = ['menunggu' => 'Menunggu persetujuan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean', 'urutan' => 'integer', 'durasi_bulan' => 'integer', 'berakhir_at' => 'datetime'];
    }

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('aktif', true)->where('status', 'disetujui')
            ->where(fn ($w) => $w->whereNull('berakhir_at')->orWhere('berakhir_at', '>', now()))
            ->orderBy('urutan')->orderBy('id');
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function getKedaluwarsaAttribute(): bool
    {
        return $this->berakhir_at !== null && $this->berakhir_at->isPast();
    }

    public function getBiayaAttribute(): int
    {
        return (int) config('fouryou.harga_banner') * max(1, (int) $this->durasi_bulan);
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::disk('public')->url($this->gambar) : null;
    }
}
