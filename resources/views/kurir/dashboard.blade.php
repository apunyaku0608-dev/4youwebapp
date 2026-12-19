@extends('layouts.mobile')
@section('title', 'Tugas Kurir')

@section('screen')
<div class="hd">
  <div><h2>Halo, {{ explode(' ', auth()->user()->name)[0] }}</h2><div class="mut"><span class="dot-live"></span> Online · siap mengantar</div></div>
  <span class="bell"><x-i n="bike"/></span>
</div>

<div class="kurhero rise">
  <div class="mut" style="color:#b9b8c9">Pendapatan hari ini</div>
  <b style="font-size:28px;display:block" data-count="{{ $stat['pendapatan'] }}" data-money>{{ rupiah($stat['pendapatan']) }}</b>
  <div class="row">
    <div><b data-count="{{ $stat['hari_ini'] }}">{{ $stat['hari_ini'] }}</b><small>antaran hari ini</small></div>
    <div><b>{{ $tugas->count() }}</b><small>sedang jalan</small></div>
    <div><b>{{ rupiah($stat['total']) }}</b><small>total</small></div>
  </div>
</div>

<div class="pad">
  @if($tugas->isNotEmpty())
    <div class="sec"><h3>Sedang diantar</h3><span class="badge b">{{ $tugas->count() }}</span></div>
    <div data-stagger>@foreach($tugas as $o) @include('kurir._job', ['mode' => 'aktif']) @endforeach</div>
  @endif

  <div class="sec"><h3>Siap diambil</h3><span class="badge">{{ $tersedia->count() }}</span></div>
  <div data-stagger>
    @forelse($tersedia as $o)
      @include('kurir._job', ['mode' => 'tersedia'])
    @empty
      <div class="empty"><x-fi ic="bowl"/><p>Belum ada pesanan siap antar. @if($disiapkan) {{ $disiapkan }} pesanan sedang disiapkan kantin. @endif</p></div>
    @endforelse
  </div>
  <p class="note">Halaman ini memeriksa pesanan baru otomatis.</p>
</div>
<span class="hide" data-poll="{{ route('kurir.cek') }}" data-tanda="{{ $tanda }}" data-poll-msg="Ada pesanan baru siap diantar!"></span>
@endsection

@section('nav') @include('partials.nav-kurir') @endsection
