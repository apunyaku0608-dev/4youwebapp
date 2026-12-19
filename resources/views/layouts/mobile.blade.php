@extends('layouts.base')

@section('body')
<div class="wrap">
  <aside class="side" aria-hidden="true">
    <div class="logo u"><span>4</span>you</div>
    <h1>Pesan dari Kantin Kampus, <b>Ambil di Titik Kumpul!</b></h1>
    <p>Aplikasi pesan-antar khusus kampus untuk mahasiswa, kantin &amp; UMKM, dan kurir.</p>
    <div class="feat"><div class="ic"><x-i n="pin"/></div><div><b>Titik Kumpul</b><small>lift, taman, gerbang</small></div></div>
    <div class="feat"><div class="ic"><x-i n="clock"/></div><div><b>Pre-Order</b><small>per jam kuliah</small></div></div>
    <div class="feat"><div class="ic"><x-i n="tag"/></div><div><b>Komisi 10%</b><small>rendah untuk UMKM</small></div></div>
  </aside>

  <main class="phone @yield('phone-class')">
    <div class="view">@yield('screen')</div>
    @yield('bar')
    @hasSection('nav')
      @yield('nav')
    @endif
    @stack('sheets')
  </main>
</div>
@endsection
