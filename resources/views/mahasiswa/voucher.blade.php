@extends('layouts.mobile')
@section('title', 'Voucher')

@section('screen')
<div class="hd"><h2>Voucher</h2></div>
<div class="pad" data-stagger>
  <div class="vc card">
    <x-fi ic="promo"/>
    <div class="tx"><b>Gratis ongkir Member Gold</b><div class="mut">Otomatis untuk semua pesanan dalam kampus</div></div>
    <span class="badge g">Aktif</span>
  </div>
  @foreach($vouchers as $kode => $v)
    <div class="vc card">
      <x-fi ic="promo"/>
      <div class="tx"><b>{{ $kode }}</b><div class="mut">{{ $v['nama'] }} · min. {{ rupiah($v['min']) }}</div></div>
      @if($dipakai === $kode)
        <span class="badge">Dipakai</span>
      @else
        <form method="POST" action="{{ route('cart.voucher') }}" data-noload>@csrf<input type="hidden" name="kode" value="{{ $kode }}"><button class="btn sm" type="submit">Pakai</button></form>
      @endif
    </div>
  @endforeach
  <p class="note">Voucher yang dipakai akan dihitung otomatis di keranjang.</p>
</div>
@endsection

@section('nav') @include('partials.nav-mahasiswa') @endsection
