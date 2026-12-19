<?php

namespace App\Http\Controllers\Kantin;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function kantin(Request $request): Kantin
    {
        $kantin = $request->user()->kantin;
        if (! $kantin) {
            $kantin = Kantin::create(['user_id' => $request->user()->id, 'nama' => 'Kantin '.$request->user()->name]);
        }

        return $kantin;
    }

    /** Pesanan yang memuat menu kantin ini, dengan item milik kantin ini saja. */
    private function pesanan(Kantin $kantin, array $status)
    {
        return Order::whereIn('status', $status)
            ->whereHas('items', fn ($q) => $q->where('kantin_id', $kantin->id))
            ->with(['items' => fn ($q) => $q->where('kantin_id', $kantin->id), 'titik', 'user', 'kurir'])
            ->orderBy('paid_at')->get();
    }

    public function index(Request $request)
    {
        $kantin = $this->kantin($request);
        $aktif = $this->pesanan($kantin, ['dibayar', 'disiapkan', 'siap_antar', 'diantar', 'tiba']);

        $kolom = [
            'baru' => $aktif->filter(fn ($o) => $o->items->contains('status', 'menunggu')),
            'disiapkan' => $aktif->filter(fn ($o) => ! $o->items->contains('status', 'menunggu') && $o->items->contains('status', 'disiapkan')),
            'siap' => $aktif->filter(fn ($o) => $o->items->every(fn ($i) => $i->status === 'siap')),
        ];

        $hariIni = OrderItem::where('kantin_id', $kantin->id)
            ->whereHas('order', fn ($q) => $q->whereNotIn('status', ['menunggu_bayar', 'batal'])->whereDate('paid_at', today()));
        $omzet = (int) (clone $hariIni)->selectRaw('COALESCE(SUM(harga*qty),0) as t')->value('t');

        $stat = [
            'pesanan' => (clone $hariIni)->distinct()->count('order_id'),
            'omzet' => $omzet,
            'komisi' => (int) round($omzet * config('fouryou.komisi')),
            'bersih' => $omzet - (int) round($omzet * config('fouryou.komisi')),
            'menu' => $kantin->menus()->count(),
        ];

        $terlaris = OrderItem::where('kantin_id', $kantin->id)
            ->whereHas('order', fn ($q) => $q->whereNotIn('status', ['menunggu_bayar', 'batal']))
            ->selectRaw('nama, ikon, SUM(qty) as terjual')->groupBy('nama', 'ikon')->orderByDesc('terjual')->limit(5)->get();

        return view('kantin.dashboard', compact('kantin', 'kolom', 'stat', 'terlaris') + ['tanda' => $this->tanda($kantin)]);
    }

    /** Penanda perubahan untuk polling (jumlah & id pesanan baru). */
    private function tanda(Kantin $kantin): string
    {
        $o = OrderItem::where('kantin_id', $kantin->id)
            ->whereHas('order', fn ($q) => $q->whereIn('status', ['dibayar', 'disiapkan', 'siap_antar', 'diantar', 'tiba', 'selesai']))
            ->selectRaw('COUNT(*) c, MAX(order_id) m')->first();
        $kurir = Order::whereHas('items', fn ($q) => $q->where('kantin_id', $kantin->id))->whereNotNull('kurir_id')->count();

        return $o->c.'-'.$o->m.'-'.$kurir;
    }

    public function cek(Request $request)
    {
        $kantin = $this->kantin($request);

        return response()->json([
            'tanda' => $this->tanda($kantin),
            'baru' => OrderItem::where('kantin_id', $kantin->id)->where('status', 'menunggu')
                ->whereHas('order', fn ($q) => $q->whereIn('status', ['dibayar', 'disiapkan']))->distinct()->count('order_id'),
        ]);
    }

    public function toggle(Request $request)
    {
        $kantin = $this->kantin($request);
        $kantin->update(['is_open' => ! $kantin->is_open]);

        return back()->with('toast', $kantin->is_open ? 'Kantin dibuka. Pesanan bisa masuk.' : 'Kantin ditutup sementara.');
    }

    public function terima(Request $request, Order $order)
    {
        $kantin = $this->kantin($request);
        abort_unless(in_array($order->status, ['dibayar', 'disiapkan'], true), 422, 'Status pesanan tidak sesuai.');
        $n = $order->items()->where('kantin_id', $kantin->id)->where('status', 'menunggu')->update(['status' => 'disiapkan']);
        abort_if($n === 0, 404);
        $order->sinkronStatusKantin();

        return back()->with('toast', "Pesanan {$order->kode} diterima. Selamat memasak!");
    }

    public function siap(Request $request, Order $order)
    {
        $kantin = $this->kantin($request);
        abort_unless(in_array($order->status, ['dibayar', 'disiapkan'], true), 422, 'Status pesanan tidak sesuai.');
        $n = $order->items()->where('kantin_id', $kantin->id)->where('status', '!=', 'siap')->update(['status' => 'siap']);
        abort_if($n === 0, 404);
        $order->sinkronStatusKantin();
        $order->refresh();

        return back()->with('toast', $order->status === 'siap_antar'
            ? "Pesanan {$order->kode} siap. Kurir akan segera mengambil."
            : "Bagianmu siap. Menunggu kantin lain di pesanan {$order->kode}.");
    }

    public function laporan(Request $request)
    {
        $kantin = $this->kantin($request);
        $dari = $request->date('dari') ?? now()->subDays(6)->startOfDay();
        $sampai = ($request->date('sampai') ?? now())->endOfDay();

        $harian = OrderItem::where('kantin_id', $kantin->id)
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['menunggu_bayar', 'batal'])
            ->whereBetween('orders.paid_at', [$dari, $sampai])
            ->selectRaw('DATE(orders.paid_at) as tgl, COUNT(DISTINCT orders.id) as pesanan, SUM(order_items.harga*order_items.qty) as omzet')
            ->groupBy('tgl')->orderBy('tgl')->get()->keyBy('tgl');

        $hari = [];
        for ($d = $dari->copy()->startOfDay(); $d <= $sampai; $d->addDay()) {
            $row = $harian->get($d->toDateString());
            $hari[] = ['tgl' => $d->copy(), 'pesanan' => (int) ($row->pesanan ?? 0), 'omzet' => (int) ($row->omzet ?? 0)];
        }
        $total = array_sum(array_column($hari, 'omzet'));

        $riwayat = $this->pesanan($kantin, ['selesai', 'diantar', 'tiba', 'siap_antar', 'disiapkan', 'dibayar'])
            ->filter(fn ($o) => $o->paid_at && $o->paid_at->between($dari, $sampai))->sortByDesc('paid_at');

        return view('kantin.laporan', compact('kantin', 'hari', 'total', 'riwayat', 'dari', 'sampai'));
    }

    public function profil(Request $request)
    {
        return view('kantin.profil', ['kantin' => $this->kantin($request)]);
    }

    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:100'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i'],
            'ikon' => ['required', 'in:'.implode(',', array_keys(config('fouryou.ikon')))],
        ]);
        $this->kantin($request)->update($data);

        return back()->with('toast', 'Profil kantin disimpan.');
    }
}
