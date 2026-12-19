@extends('layouts.mobile')
@section('title', 'Riwayat Antaran')

@section('screen')
<div class="hd"><h2>Riwayat Antaran</h2><span class="badge g">{{ $orders->total() }} selesai</span></div>
<div class="pad">
  <div data-stagger>
    @forelse($orders as $o)
      @include('kurir._job', ['mode' => 'riwayat'])
    @empty
      <div class="empty"><x-fi ic="cup"/><p>Belum ada antaran selesai.</p></div>
    @endforelse
  </div>
  @if($orders->hasPages())
    <div class="pagin">
      @if($orders->previousPageUrl())<a href="{{ $orders->previousPageUrl() }}">‹</a>@endif
      <span class="on">{{ $orders->currentPage() }}</span>
      @if($orders->nextPageUrl())<a href="{{ $orders->nextPageUrl() }}">›</a>@endif
    </div>
  @endif
</div>
@endsection

@section('nav') @include('partials.nav-kurir') @endsection
