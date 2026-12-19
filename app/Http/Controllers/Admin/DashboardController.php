<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Kantin;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $dibayar = Order::whereNotIn('status', ['menunggu_bayar', 'batal']);
        $gmv = (int) (clone $dibayar)->sum('subtotal');

        $tujuh = collect(range(6, 0))->map(function ($i) {
            $d = now()->subDays($i);
            $q = Order::whereNotIn('status', ['menunggu_bayar', 'batal'])->whereDate('paid_at', $d->toDateString());

            return ['tgl' => $d, 'jumlah' => (clone $q)->count(), 'nilai' => (int) $q->sum('total')];
        });

        return view('admin.dashboard', [
            'stat' => [
                'mahasiswa' => User::where('role', 'mahasiswa')->count(),
                'kurir' => User::where('role', 'kurir')->count(),
                'kantin' => Kantin::count(),
                'pesanan' => (clone $dibayar)->count(),
                'gmv' => $gmv,
                'komisi' => (int) round($gmv * config('fouryou.komisi')),
                'banner' => Banner::where('aktif', true)->count(),
            ],
            'tujuh' => $tujuh,
            'terbaru' => Order::with('user', 'items.kantin')->latest()->limit(8)->get(),
            'banners' => Banner::tampil()->get(),
        ]);
    }
}
