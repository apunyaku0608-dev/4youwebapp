@extends('layouts.mobile')
@section('title', 'Siap Diambil')

@section('screen')
<div class="ok">
  @foreach([['#E8743B', 18, 28, 0], ['#3D7FE0', 34, 10, .3], ['#E8743B', 74, 12, .6], ['#3D7FE0', 86, 26, .2], ['#2FA65A', 14, 58, .8], ['#F6B04B', 88, 60, .5]] as [$c, $x, $y, $d])
    <span class="conf" style="background:{{ $c }};left:{{ $x }}%;top:{{ $y }}%;animation-delay:{{ $d }}s"></span>
  @endforeach
  <div class="ck"><x-i n="check"/></div>
  <h2 class="rise" style="--i:3">{{ $order->status === 'selesai' ? 'Pesanan Selesai!' : 'Pesanan Berhasil!' }}</h2>
  <div class="mut rise" style="--i:4">{{ $order->status === 'selesai' ? 'Selamat makan, semoga kuliahmu lancar' : 'Ambil pesananmu di titik kumpul' }}</div>
</div>
<div class="pad">
  <div class="code card rise" style="--i:5">
    <span class="mut">Kode ambil</span>
    <b class="k">{{ $order->kode }}</b>
    <div class="row">
      <div><span class="mut">Titik kumpul</span><br><strong>{{ $order->titik?->nama }}</strong></div>
      <div><span class="mut">Jam ambil</span><br><strong>{{ jam_label($order->jam_ambil) }}</strong></div>
    </div>
  </div>
  @if($order->status !== 'selesai')
    <div class="hint rise" style="--i:6">Tunjukkan kode ke kurir / petugas @if($order->kurir) · {{ $order->kurir->name }} @endif</div>
  @endif
  <a href="{{ route('order.index') }}" class="btn rise" style="--i:7">Lihat Pesanan</a>
  <div style="height:10px"></div>
  <a href="{{ route('beranda') }}" class="btn ol rise" style="--i:8">Pesan Lagi</a>
</div>
@if($order->status === 'tiba')
  <span class="hide" data-poll="{{ route('order.status', $order) }}" data-tanda="tiba"></span>
@endif
@endsection
