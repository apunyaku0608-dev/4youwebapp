@extends('layouts.mobile')
@section('title', 'Beranda')
@section('phone-class', \App\Support\Cart::count() ? 'has-bar' : '')

@section('screen')
<div class="hd">
  <div><h2>Kampus Unpam</h2><div class="mut">Hai {{ explode(' ', auth()->user()->name)[0] }}, antar ke titik kumpul</div></div>
  <a href="{{ route('order.index') }}" class="bell" aria-label="Notifikasi pesanan"><x-i n="bell"/>@if($aktif)<i></i>@endif</a>
</div>

<div class="pad">
  <form method="GET" action="{{ route('beranda') }}" class="srch" role="search">
    <x-i n="search"/>
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari makan di kampus" aria-label="Cari menu">
    @if($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
  </form>

  @if($aktif)
    <a href="{{ in_array($aktif->status, ['tiba']) ? route('order.siap', $aktif) : route('order.lacak', $aktif) }}" class="aktif-card rise lift">
      <span class="dot-live"></span>
      <div><b style="font-size:14px">Pesanan {{ $aktif->kode }}</b><div class="mut">{{ $aktif->status_label }} · ambil {{ jam_label($aktif->jam_ambil) }}</div></div>
      <span class="go"><x-i n="back" sm/></span>
    </a>
  @endif

  @if($banners->isNotEmpty() && !$hasil)
    <div class="banners rise" style="--i:1">
      <div class="btrack">
        @foreach($banners as $b)<x-banner :b="$b"/>@endforeach
      </div>
      @if($banners->count() > 1)
        <div class="bdots">@foreach($banners as $i => $b)<button type="button" class="{{ $i ? '' : 'on' }}" aria-label="Banner {{ $i + 1 }}"></button>@endforeach</div>
      @endif
    </div>
  @endif

  <div class="cats" data-stagger>
    @foreach([['Makanan', 'bowl'], ['Minuman', 'cup'], ['Snack', 'snack'], ['Promo', 'promo']] as [$n, $f])
      <a href="{{ $kategori === $n ? route('beranda', array_filter(['q' => $q])) : route('beranda', array_filter(['kategori' => $n, 'q' => $q])) }}" class="cat {{ $kategori === $n ? 'on' : '' }}"><x-fi :ic="$f"/>{{ $n }}</a>
    @endforeach
  </div>

  @if($hasil !== null)
    <div class="sec">
      <h3>{{ $kategori === 'Promo' ? 'Promo hemat (≤ Rp8.000)' : ($kategori ?: 'Hasil pencarian') }}@if($q) <span class="mut">“{{ $q }}”</span>@endif</h3>
      <a href="{{ route('beranda') }}" class="lnk">Tutup</a>
    </div>
    <div data-stagger>
      @forelse($hasil as $menu)
        <div class="item">
          <x-fi :ic="$menu->ikon" :foto="$menu->foto_url"/>
          <div class="tx"><b>{{ $menu->nama }}</b><div class="mut">{{ $menu->kantin->nama }} • {{ $menu->deskripsi }}</div><div class="price">{{ rupiah($menu->harga) }}</div></div>
          @include('partials.qty')
        </div>
      @empty
        <div class="empty"><x-fi ic="bowl"/><p>Tidak ada menu yang cocok.</p></div>
      @endforelse
    </div>
  @else
    <div class="sec"><h3>Kantin Terdekat</h3><span class="mut">{{ $kantins->where('is_open', true)->count() }} buka</span></div>
    <div data-stagger>
      @foreach($kantins as $k)
        <a href="{{ route('kantin.show', $k) }}" class="krow card lift {{ $k->is_open ? '' : 'tutup' }}">
          <x-fi :ic="$k->ikon"/>
          <div style="flex:1"><b>{{ $k->nama }}</b><span class="mut"><span class="star">★</span> {{ number_format($k->rating, 1, ',', '') }} • {{ $k->lokasi }} • {{ $k->menus_count }} menu</span></div>
          <span class="badge {{ $k->is_open ? '' : 'n' }}">{{ $k->is_open ? 'Buka' : 'Tutup' }}</span>
        </a>
      @endforeach
    </div>
  @endif
</div>
@endsection

@section('bar') @include('partials.cartbar', ['withNav' => true]) @endsection
@section('nav') @include('partials.nav-mahasiswa') @endsection
