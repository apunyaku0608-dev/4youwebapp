@extends('layouts.mobile')
@section('title', 'Pembayaran')

@section('screen')
@include('partials.top', ['back' => route('order.index'), 'title' => 'Pembayaran'])
<form method="POST" action="{{ route('order.bayar', $order) }}" class="pad" data-pay>
  @csrf
  <div class="paytop rise">
    <div><span class="mut">Total pembayaran</span><b>{{ rupiah($order->total) }}</b></div>
    <div class="cd">Bayar <span data-countdown="{{ $order->expires_at->toIso8601String() }}">15:00</span></div>
  </div>

  <h3 style="font-size:15px;margin-top:18px">Metode pembayaran</h3>
  <div class="meths" data-stagger>
    @foreach($metode as $m => $warna)
      <label class="opt"><input type="radio" name="metode" value="{{ $m }}" @checked($loop->first)><span class="meth"><i style="background:{{ $warna }}"></i>{{ $m }}</span></label>
    @endforeach
  </div>

  <div class="qrbox rise" style="--i:3">
    <div data-pane="qris">
      <div class="qrtop"><span class="badge" style="background:var(--or);color:#fff">QRIS</span><span class="mut">Scan &amp; bayar</span></div>
      <div class="qrframe">{!! $order->qrSvg() !!}</div>
      <div class="mut">{{ $order->kantin_nama }}</div>
      <div class="mut" style="font-size:11px">Kode QR demo · tidak memotong saldo sungguhan</div>
    </div>
    <div data-pane="ewallet" class="hide">
      <div class="ew"><x-fi ic="promo" size="lg"/><b>Bayar dengan <span data-ew-name>GoPay</span></b>Kamu akan diminta konfirmasi di aplikasi <span data-ew-name>GoPay</span> (demo).</div>
    </div>
  </div>

  <button class="btn" type="submit" style="margin-top:16px" data-pay-btn><span data-pay-label>Bayar dengan QRIS</span></button>
  <p class="note">Pembayaran aman &amp; terverifikasi</p>
</form>
<form method="POST" action="{{ route('order.batal', $order) }}" class="pad" data-confirm="Batalkan pesanan {{ $order->kode }}?" style="margin-top:6px">
  @csrf
  <button class="btn ghost" type="submit" style="color:var(--mut)">Batalkan pesanan</button>
</form>
@endsection

@push('sheets')
<div class="overlay" id="pay-overlay" aria-live="assertive">
  <div data-ov="proses" style="display:grid;justify-items:center;gap:14px"><div class="big-spin"></div><b>Memproses pembayaran…</b><span class="mut">Jangan tutup halaman ini</span></div>
  <div data-ov="ok" class="hide" style="display:grid;justify-items:center;gap:12px"><div class="okc"><x-i n="check"/></div><b style="font-size:18px">Pembayaran berhasil!</b><span class="mut">{{ rupiah($order->total) }} · {{ $order->kode }}</span></div>
</div>
@endpush
