<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $with = ['items.kantin', 'titik', 'user'];

        return view('kurir.dashboard', [
            'tersedia' => Order::where('status', 'siap_antar')->whereNull('kurir_id')->with($with)->orderBy('jam_ambil')->orderBy('paid_at')->get(),
            'disiapkan' => Order::whereIn('status', ['dibayar', 'disiapkan'])->count(),
            'tugas' => $user->antaran()->whereIn('status', ['diantar', 'tiba'])->with($with)->orderBy('diantar_at')->get(),
            'stat' => [
                'hari_ini' => $user->antaran()->where('status', 'selesai')->whereDate('selesai_at', today())->count(),
                'pendapatan' => (int) $user->antaran()->where('status', 'selesai')->whereDate('selesai_at', today())->sum('biaya_layanan'),
                'total' => (int) $user->antaran()->where('status', 'selesai')->sum('biaya_layanan'),
            ],
            'tanda' => $this->tanda(),
        ]);
    }

    private function tanda(): string
    {
        return Order::where('status', 'siap_antar')->whereNull('kurir_id')->count().'-'.(int) Order::where('status', 'siap_antar')->max('id');
    }

    public function cek()
    {
        return response()->json(['tanda' => $this->tanda(), 'tersedia' => Order::where('status', 'siap_antar')->whereNull('kurir_id')->count()]);
    }

    public function riwayat(Request $request)
    {
        $orders = $request->user()->antaran()->where('status', 'selesai')->with('items.kantin', 'titik', 'user')->latest('selesai_at')->paginate(15);

        return view('kurir.riwayat', compact('orders'));
    }

    public function ambil(Request $request, Order $order)
    {
        $ok = DB::transaction(function () use ($request, $order) {
            $o = Order::whereKey($order->id)->lockForUpdate()->first();
            if ($o->status !== 'siap_antar' || $o->kurir_id) {
                return false;
            }
            $o->update(['kurir_id' => $request->user()->id, 'status' => 'diantar', 'diantar_at' => now()]);

            return true;
        });

        return back()->with('toast', $ok ? "Pesanan {$order->kode} diambil. Antar ke titik kumpul ya!" : 'Pesanan sudah diambil kurir lain.');
    }

    public function tiba(Request $request, Order $order)
    {
        abort_unless($order->kurir_id === $request->user()->id && $order->status === 'diantar', 403);
        $order->update(['status' => 'tiba', 'tiba_at' => now()]);

        return back()->with('toast', 'Sudah tiba. Minta mahasiswa menunjukkan kode ambil.');
    }

    public function selesai(Request $request, Order $order)
    {
        abort_unless($order->kurir_id === $request->user()->id && in_array($order->status, ['diantar', 'tiba'], true), 403);
        $kode = strtoupper(preg_replace('/\s+/', '', (string) $request->input('kode')));
        if (! str_starts_with($kode, '4Y-')) {
            $kode = '4Y-'.ltrim($kode, '-');
        }
        if ($kode !== $order->kode) {
            return back()->with('toast', 'Kode ambil tidak cocok. Cek lagi ke mahasiswa.')->with('salah', $order->id);
        }
        $order->update(['status' => 'selesai', 'selesai_at' => now(), 'tiba_at' => $order->tiba_at ?? now()]);

        return back()->with('toast', 'Antaran selesai! +'.rupiah($order->biaya_layanan));
    }
}
