@extends('layouts.mobile')
@section('title', $kantin->nama)
@section('phone-class', \App\Support\Cart::count() ? 'has-bar' : '')

@section('screen')
@include('partials.top', ['back' => route('beranda'), 'title' => 'Menu Kantin'])
<div class="pad">
  <div class="khd rise">
    <x-fi :ic="$kantin->ikon" size="lg" class="white"/>
    <div><b>{{ $kantin->nama }}</b><div class="mut"><span class="star">★</span> {{ number_format($kantin->rating, 1, ',', '') }} • {{ $kantin->lokasi }}</div><div class="mut">Buka {{ $kantin->jam_label }}</div></div>
    @unless($kantin->is_open)<span class="badge n" style="margin-left:auto;position:relative;z-index:1">Tutup</span>@endunless
  </div>

  <div class="chips" data-filter-group="#menu-list" role="tablist">
    @foreach(['Semua', ...config('fouryou.kategori')] as $c)
      <button type="button" class="chip {{ $loop->first ? 'on' : '' }}" data-filter="{{ $c }}">{{ $c }}</button>
    @endforeach
  </div>

  <div id="menu-list" data-stagger>
    @forelse($kantin->menus as $menu)
      <div class="item {{ $menu->tersedia && $kantin->is_open ? '' : 'habis' }}" data-cat="{{ $menu->kategori }}">
        <x-fi :ic="$menu->ikon" :foto="$menu->foto_url"/>
        <div class="tx"><b>{{ $menu->nama }}</b><div class="mut">{{ $menu->deskripsi }}</div><div class="price">{{ rupiah($menu->harga) }}</div></div>
        @if($kantin->is_open) @include('partials.qty') @endif
      </div>
    @empty
      <div class="empty"><x-fi ic="bowl"/><p>Kantin ini belum punya menu.</p></div>
    @endforelse
  </div>
  <div class="empty hide" data-filter-empty>Belum ada menu di kategori ini.</div>
</div>
@endsection

@section('bar') @include('partials.cartbar') @endsection
