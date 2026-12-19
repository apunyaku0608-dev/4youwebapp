<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\TitikKumpul;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    /** AJAX: tambah/kurangi item. */
    public function item(Request $request)
    {
        $data = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'delta' => ['required', 'integer', 'between:-50,50'],
        ]);
        $menu = Menu::with('kantin')->findOrFail($data['menu_id']);

        if ($data['delta'] > 0 && (! $menu->tersedia || ! $menu->kantin->is_open || ! $menu->kantin->pemilik?->isAktif())) {
            return response()->json(['message' => $menu->nama.' sedang tidak tersedia.'], 422);
        }

        $qty = max(0, Cart::qty($menu->id) + $data['delta']);
        Cart::set($menu->id, $qty);
        $r = Cart::ringkasan();

        return response()->json([
            'qty' => $qty,
            'nama' => $menu->nama,
            'count' => Cart::count(),
            'subtotal' => $r['subtotal'],
            'subtotal_fmt' => rupiah($r['subtotal']),
            'diskon_fmt' => rupiah($r['diskon']),
            'diskon' => $r['diskon'],
            'total_fmt' => rupiah($r['total']),
            'item_fmt' => rupiah($menu->harga * $qty),
        ]);
    }

    public function index()
    {
        return view('mahasiswa.keranjang', Cart::ringkasan() + [
            'po' => Cart::preorder(),
            'voucher' => Cart::voucher(),
        ]);
    }

    public function preorder(Request $request)
    {
        if (Cart::count() === 0) {
            return redirect()->route('beranda')->with('toast', 'Keranjangmu masih kosong.');
        }

        return view('mahasiswa.preorder', [
            'po' => Cart::preorder(),
            'titiks' => TitikKumpul::orderBy('id')->get(),
            'jamList' => config('fouryou.jam_ambil'),
            'dariKeranjang' => $request->boolean('ubah'),
            'jumlahKantin' => Cart::items()->pluck('kantin_id')->unique()->count(),
        ]);
    }

    public function savePreorder(Request $request)
    {
        $data = $request->validate([
            'jam' => ['required', Rule::in(array_keys(config('fouryou.jam_ambil')))],
            'titik' => ['required', 'exists:titik_kumpuls,id'],
        ]);
        session(['po' => ['jam' => $data['jam'], 'titik' => (int) $data['titik']]]);

        return redirect()->route('cart.index');
    }

    public function voucher(Request $request)
    {
        $kode = strtoupper(trim((string) $request->input('kode')));
        $v = config("fouryou.voucher.$kode");
        if (! $v) {
            return back()->with('toast', 'Kode voucher tidak ditemukan.');
        }
        session(['voucher' => $kode]);
        $sub = Cart::subtotal();

        return back()->with('toast', $sub >= $v['min'] ? "Voucher $kode dipakai." : "Voucher $kode disimpan, minimal belanja ".rupiah($v['min']).'.');
    }

    public function hapusVoucher()
    {
        session()->forget('voucher');

        return back()->with('toast', 'Voucher dilepas.');
    }
}
