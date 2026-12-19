@extends('layouts.mobile')
@section('title', 'Pesanan')

@section('screen')
<div class="hd"><h2>Pesanan</h2></div>
<div class="pad">
  @php
    $link = fn ($o) => match (true) {
      $o->status === 'menunggu_bayar' => route('order.bayar', $o),
      in_array($o->status, ['tiba', 'selesai']) => route('order.siap', $o),
      $o->status === 'batal' => null,
      default => route('order.lacak', $o),
    };
    $warna = ['menunggu_bayar' => 'y', 'dibayar' => '', 'disiapkan' => '', 'siap_antar' => 'b', 'diantar' => 'b', 'tiba' => 'g', 'selesai' => 'g', 'batal' => 'r'];
  @endphp

  @if($aktif->isEmpty() && $riwayat->isEmpty())
    <div class="empty"><x-fi ic="bowl"/><p>Belum ada pesanan.</p><a href="{{ route('beranda') }}" class="btn">Pesan sekarang</a></div>
  @endif

  @if($aktif->isNotEmpty())
    <div class="sec" style="margin-top:0"><h3>Sedang berjalan</h3><span class="dot-live"></span></div>
    <div data-stagger>
      @foreach($aktif as $o)
        <a href="{{ $link($o) }}" class="ord card lift">
          <div class="r1"><b>{{ $o->kode }}</b><span class="badge {{ $warna[$o->status] ?? '' }}">{{ $o->status_label }}</span></div>
          <div class="its">{{ $o->items->map(fn ($i) => $i->qty.'× '.$i->nama)->implode(', ') }}</div>
          <div class="r1"><span class="mut">{{ $o->kantin_nama }} · ambil {{ jam_label($o->jam_ambil) }}</span><span class="price">{{ rupiah($o->total) }}</span></div>
        </a>
      @endforeach
    </div>
  @endif

  @if($riwayat->isNotEmpty())
    <div class="sec"><h3>Riwayat</h3></div>
    <div data-stagger>
      @foreach($riwayat as $o)
        @php $url = $link($o); @endphp
        <{{ $url ? 'a' : 'div' }} @if($url) href="{{ $url }}" @endif class="ord card {{ $url ? 'lift' : '' }}" @if(!$url) style="opacity:.7" @endif>
          <div class="r1"><b>{{ $o->kode }}</b><span class="badge {{ $warna[$o->status] }}">{{ $o->status_label }}</span></div>
          <div class="its">{{ $o->items->map(fn ($i) => $i->qty.'× '.$i->nama)->implode(', ') }}</div>
          <div class="r1"><span class="mut">{{ $o->created_at->translatedFormat('d M, H.i') }} · {{ $o->metode_bayar ?? '-' }}</span><span class="price">{{ rupiah($o->total) }}</span></div>
        </{{ $url ? 'a' : 'div' }}>
      @endforeach
    </div>
  @endif
</div>
@if($aktif->whereNotIn('status', ['menunggu_bayar'])->isNotEmpty())
  <span class="hide" data-poll="{{ route('order.status', $aktif->whereNotIn('status', ['menunggu_bayar'])->first()) }}" data-tanda="{{ $aktif->whereNotIn('status', ['menunggu_bayar'])->first()->status }}"></span>
@endif
@endsection

@section('nav') @include('partials.nav-mahasiswa') @endsection
