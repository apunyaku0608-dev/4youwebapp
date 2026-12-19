<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private function milik(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 403);
    }

    public function checkout(Request $request)
    {
        $r = Cart::ringkasan();
        if ($r['items']->isEmpty()) {
            return redirect()->route('beranda')->with('toast', 'Keranjangmu masih kosong.');
        }
        $tutup = $r['items']->first(fn ($m) => ! $m->kantin->is_open);
        if ($tutup) {
            return back()->with('toast', $tutup->kantin->nama.' sedang tutup. Hapus menunya dulu.');
        }
        $po = Cart::preorder();

        $order = DB::transaction(function () use ($request, $r, $po) {
            $order = Order::create([
                'kode' => Order::kodeBaru(),
                'user_id' => $request->user()->id,
                'titik_kumpul_id' => $po['titik_id'],
                'jam_ambil' => $po['jam'],
                'subtotal' => $r['subtotal'],
                'biaya_layanan' => $r['layanan'],
                'diskon' => $r['diskon'],
                'total' => $r['total'],
                'voucher' => $r['diskon'] ? Cart::voucher() : null,
                'status' => 'menunggu_bayar',
                'expires_at' => now()->addMinutes(config('fouryou.batas_bayar')),
            ]);
            foreach ($r['items'] as $m) {
                $order->items()->create([
                    'menu_id' => $m->id, 'kantin_id' => $m->kantin_id, 'nama' => $m->nama,
                    'ikon' => $m->ikon, 'harga' => $m->harga, 'qty' => $m->qty,
                ]);
            }

            return $order;
        });

        Cart::clear();

        return redirect()->route('order.bayar', $order);
    }

    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items.kantin')->latest()->get();
        $orders->each->cekKedaluwarsa();

        return view('mahasiswa.pesanan', [
            'aktif' => $orders->filter(fn ($o) => in_array($o->status, ['menunggu_bayar', ...Order::AKTIF], true)),
            'riwayat' => $orders->filter(fn ($o) => in_array($o->status, ['selesai', 'batal'], true)),
        ]);
    }

    public function bayar(Request $request, Order $order)
    {
        $this->milik($request, $order);
        $order->cekKedaluwarsa();
        if ($order->status !== 'menunggu_bayar') {
            return $order->status === 'batal'
                ? redirect()->route('order.index')->with('toast', 'Waktu bayar habis, pesanan dibatalkan.')
                : redirect()->route('order.lacak', $order);
        }
        $order->load('items.kantin');

        return view('mahasiswa.bayar', ['order' => $order, 'metode' => config('fouryou.metode_bayar')]);
    }

    /** Pembayaran DEMO: langsung dianggap berhasil. */
    public function prosesBayar(Request $request, Order $order)
    {
        $this->milik($request, $order);
        $data = $request->validate(['metode' => ['required', Rule::in(array_keys(config('fouryou.metode_bayar')))]]);
        $order->cekKedaluwarsa();
        if ($order->status !== 'menunggu_bayar') {
            return redirect()->route('order.index')->with('toast', 'Pesanan ini tidak bisa dibayar lagi.');
        }
        $order->update(['status' => 'dibayar', 'metode_bayar' => $data['metode'], 'paid_at' => now()]);

        return redirect()->route('order.lacak', $order)->with('toast', 'Pembayaran berhasil!');
    }

    public function lacak(Request $request, Order $order)
    {
        $this->milik($request, $order);
        if ($order->status === 'menunggu_bayar') {
            return redirect()->route('order.bayar', $order);
        }
        $order->load('items.kantin', 'kurir', 'titik');

        return view('mahasiswa.lacak', compact('order'));
    }

    /** JSON untuk polling halaman lacak. */
    public function status(Request $request, Order $order)
    {
        $this->milik($request, $order);
        $order->load('kurir');

        return response()->json([
            'status' => $order->status,
            'label' => $order->status_label,
            'step' => $order->step,
            'kurir' => $order->kurir ? ['nama' => $order->kurir->name, 'phone' => $order->kurir->phone] : null,
            'diantar_detik' => $order->diantar_at ? (int) $order->diantar_at->diffInSeconds(now()) : null,
            'siap_url' => route('order.siap', $order),
        ]);
    }

    public function siap(Request $request, Order $order)
    {
        $this->milik($request, $order);
        if (! in_array($order->status, ['tiba', 'selesai'], true)) {
            return redirect()->route('order.lacak', $order);
        }
        $order->load('titik', 'kurir');

        return view('mahasiswa.siap', compact('order'));
    }

    public function batal(Request $request, Order $order)
    {
        $this->milik($request, $order);
        if (! in_array($order->status, ['menunggu_bayar', 'dibayar'], true)) {
            return back()->with('toast', 'Pesanan sudah diproses kantin, tidak bisa dibatalkan.');
        }
        $order->update(['status' => 'batal']);

        return redirect()->route('order.index')->with('toast', 'Pesanan '.$order->kode.' dibatalkan.');
    }
}
