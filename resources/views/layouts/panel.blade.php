@extends('layouts.base')

@php
  $u = auth()->user();
  $nav = $u->role === 'admin'
    ? [['admin.dashboard', 'grid', 'Dashboard'], ['admin.verifikasi.*', 'check', 'Verifikasi Akun'], ['admin.banner.*', 'image', 'Banner'], ['admin.user.*', 'users', 'Pengguna']]
    : [['kantin.dashboard', 'grid', 'Pesanan Masuk'], ['kantin.menu.*', 'bowl', 'Menu'], ['kantin.banner.*', 'image', 'Banner Promosi'], ['kantin.laporan', 'chart', 'Laporan'], ['kantin.profil', 'store', 'Profil Kantin']];
  $badge = [];
  if ($u->role === 'admin') {
    $badge['admin.verifikasi.*'] = \App\Models\User::whereIn('role', \App\Models\User::PERLU_VERIFIKASI)->where('status_akun', 'menunggu')->count();
    $badge['admin.banner.*'] = \App\Models\Banner::where('status', 'menunggu')->count();
  } else {
    $badge['kantin.banner.*'] = $u->kantin ? $u->kantin->banners()->where('status', 'menunggu')->count() : 0;
    $badge['kantin.dashboard'] = $baruCount ?? 0;
  }
@endphp

@section('body')
<div class="panel">
  <aside class="sidebar" aria-label="Menu panel">
    <a href="{{ $u->homeRoute() }}" class="logo"><span>4</span>you</a>
    <div class="who">
      <span class="av">{{ $u->inisial }}</span>
      <div><b>{{ $u->role === 'kantin' ? ($u->kantin->nama ?? $u->name) : $u->name }}</b><span class="mut">{{ \App\Models\User::ROLES[$u->role] }}</span></div>
    </div>
    @foreach($nav as [$r, $ic, $label])
      @php $href = route(str_replace('.*', '.index', $r)); @endphp
      <a href="{{ $href }}" class="snav {{ request()->routeIs($r) ? 'on' : '' }}">
        @if($ic === 'bowl')<svg class="i" aria-hidden="true"><use href="#i-doc"/></svg>@else<x-i :n="$ic"/>@endif
        {{ $label }}
        @if(!empty($badge[$r]))<em @if($r === 'kantin.banner.*') style="background:var(--yl)" @endif>{{ $badge[$r] }}</em>@endif
      </a>
    @endforeach
    <div class="bottom">
      <form method="POST" action="{{ route('logout') }}" data-confirm="Keluar dari panel?">
        @csrf
        <button type="submit" class="snav" style="width:100%"><x-i n="logout"/> Keluar</button>
      </form>
    </div>
  </aside>
  <div class="scrim"></div>

  <div>
    <div class="mtop">
      <button type="button" class="ib" data-nav-toggle aria-label="Buka menu"><x-i n="menu"/></button>
      <span class="logo"><span>4</span>you</span>
      <span class="ib" style="background:var(--orl);color:var(--or);font-weight:700;font-size:13px">{{ $u->inisial }}</span>
    </div>
    <main class="main">
      <div class="ptop rise">
        <div><h1>@yield('heading')</h1>@hasSection('sub')<div class="sub">@yield('sub')</div>@endif</div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">@yield('actions')</div>
      </div>
      @yield('content')
    </main>
  </div>
</div>
@endsection
