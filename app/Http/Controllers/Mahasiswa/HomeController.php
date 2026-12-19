<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Kantin;
use App\Models\Menu;
use App\Support\Cart;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = $request->query('kategori');

        $hasil = null;
        if ($q !== '' || $kategori) {
            $hasil = Menu::with('kantin')
                ->where('tersedia', true)
                ->whereHas('kantin', fn ($k) => $k->where('is_open', true)->terverifikasi())
                ->when($kategori === 'Promo', fn ($m) => $m->where('harga', '<=', 8000))
                ->when($kategori && $kategori !== 'Promo', fn ($m) => $m->where('kategori', $kategori))
                ->when($q !== '', fn ($m) => $m->where(fn ($w) => $w->where('nama', 'like', "%$q%")
                    ->orWhere('deskripsi', 'like', "%$q%")
                    ->orWhereHas('kantin', fn ($k) => $k->where('nama', 'like', "%$q%"))))
                ->orderBy('harga')->get();
        }

        return view('mahasiswa.beranda', [
            'banners' => Banner::tampil()->get(),
            'kantins' => Kantin::terverifikasi()->withCount(['menus' => fn ($m) => $m->where('tersedia', true)])->orderByDesc('is_open')->orderByDesc('rating')->get(),
            'hasil' => $hasil,
            'q' => $q,
            'kategori' => $kategori,
            'cart' => Cart::raw(),
            'aktif' => $request->user()->orders()->whereIn('status', ['dibayar', 'disiapkan', 'siap_antar', 'diantar', 'tiba'])->latest()->first(),
        ]);
    }

    public function kantin(Kantin $kantin)
    {
        abort_unless($kantin->pemilik?->isAktif(), 404);
        $kantin->load(['menus' => fn ($m) => $m->orderByDesc('tersedia')->orderBy('kategori')->orderBy('nama')]);

        return view('mahasiswa.kantin', ['kantin' => $kantin, 'cart' => Cart::raw()]);
    }

    public function voucher()
    {
        return view('mahasiswa.voucher', ['vouchers' => config('fouryou.voucher'), 'dipakai' => Cart::voucher()]);
    }
}
