<?php

namespace App\Support;

use App\Models\Menu;
use App\Models\TitikKumpul;
use Illuminate\Support\Collection;

/**
 * Keranjang disimpan di session: ['menu_id' => qty].
 * Pre-order (jam & titik) dan voucher juga di session.
 */
class Cart
{
    public static function raw(): array
    {
        return session('cart', []);
    }

    public static function set(int $menuId, int $qty): void
    {
        $cart = self::raw();
        if ($qty <= 0) {
            unset($cart[$menuId]);
        } else {
            $cart[$menuId] = min($qty, 50);
        }
        session(['cart' => $cart]);
    }

    public static function qty(int $menuId): int
    {
        return self::raw()[$menuId] ?? 0;
    }

    public static function clear(): void
    {
        session()->forget(['cart', 'voucher']);
    }

    /** @return Collection<int, Menu> menu + atribut qty */
    public static function items(): Collection
    {
        $raw = self::raw();
        if (! $raw) {
            return collect();
        }

        return Menu::with('kantin')->whereIn('id', array_keys($raw))->where('tersedia', true)->get()
            ->each(fn ($m) => $m->qty = $raw[$m->id])
            ->sortBy('kantin_id')->values();
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function subtotal(?Collection $items = null): int
    {
        return ($items ?? self::items())->sum(fn ($m) => $m->harga * $m->qty);
    }

    public static function voucher(): ?string
    {
        return session('voucher');
    }

    public static function diskon(int $subtotal): int
    {
        $kode = self::voucher();
        $v = $kode ? config("fouryou.voucher.$kode") : null;
        if (! $v || $subtotal < $v['min']) {
            return 0;
        }
        if (isset($v['persen'])) {
            return (int) min($v['maks'], round($subtotal * $v['persen'] / 100));
        }

        return (int) $v['potongan'];
    }

    public static function preorder(): array
    {
        $jam = session('po.jam', array_key_first(config('fouryou.jam_ambil')));
        $titikId = session('po.titik') ?? TitikKumpul::query()->value('id');

        return ['jam' => $jam, 'titik_id' => $titikId, 'titik' => $titikId ? TitikKumpul::find($titikId) : null];
    }

    public static function ringkasan(): array
    {
        $items = self::items();
        $subtotal = self::subtotal($items);
        $diskon = self::diskon($subtotal);
        $layanan = $items->isEmpty() ? 0 : (int) config('fouryou.biaya_layanan');

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'layanan' => $layanan,
            'total' => max(0, $subtotal + $layanan - $diskon),
        ];
    }
}
