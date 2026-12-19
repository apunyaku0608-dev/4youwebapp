@extends('layouts.panel')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard')
@section('sub', 'Ringkasan 4you · '.now()->translatedFormat('l, d F Y'))
@section('actions')<a href="{{ route('admin.banner.create') }}" class="btn sm"><x-i n="plus" sm/> Banner baru</a>@endsection

@section('content')
@php
  $max = max(1, $tujuh->max('nilai'));
  $nVerif = \App\Models\User::whereIn('role', \App\Models\User::PERLU_VERIFIKASI)->where('status_akun', 'menunggu')->count();
  $nBanner = \App\Models\Banner::where('status', 'menunggu')->count();
@endphp
@if($nVerif || $nBanner)
  <div class="todo rise">
    <span class="ic"><x-i n="bell"/></span>
    <div style="flex:1"><b>Perlu tindakan admin</b><span class="mut">{{ collect([$nVerif ? $nVerif.' akun kantin/kurir menunggu verifikasi' : null, $nBanner ? $nBanner.' permintaan banner dari kantin' : null])->filter()->implode(' · ') }}</span></div>
    @if($nVerif)<a href="{{ route('admin.verifikasi.index') }}" class="btn sm">Verifikasi akun</a>@endif
    @if($nBanner)<a href="{{ route('admin.banner.index') }}" class="btn sm ol">Tinjau banner</a>@endif
  </div>
@endif
<div class="stats" data-stagger>
  <div class="stat card hl"><div class="ic"><x-i n="wallet"/></div><b data-count="{{ $stat['gmv'] }}" data-money>{{ rupiah($stat['gmv']) }}</b><small>Total transaksi kantin</small></div>
  <div class="stat card"><div class="ic g"><x-i n="tag"/></div><b data-count="{{ $stat['komisi'] }}" data-money>{{ rupiah($stat['komisi']) }}</b><small>Komisi 10%</small></div>
  <div class="stat card"><div class="ic b"><x-i n="doc"/></div><b data-count="{{ $stat['pesanan'] }}">{{ $stat['pesanan'] }}</b><small>Pesanan dibayar</small></div>
  <div class="stat card"><div class="ic n"><x-i n="users"/></div><b>{{ $stat['mahasiswa'] }} · {{ $stat['kurir'] }} · {{ $stat['kantin'] }}</b><small>Mahasiswa · kurir · kantin</small></div>
</div>

<div class="grid2">
  <div class="box card rise">
    <h3>Transaksi 7 hari terakhir</h3>
    <div class="bars">
      @foreach($tujuh as $i => $h)
        <div class="b {{ $h['tgl']->isToday() ? 'today' : '' }}">
          <i style="height:{{ max(2, $h['nilai'] / $max * 100) }}%;--i:{{ $i }}">@if($h['jumlah'])<span>{{ $h['jumlah'] }}×</span>@endif</i>
          <small>{{ $h['tgl']->translatedFormat('D') }}</small>
        </div>
      @endforeach
    </div>
  </div>
  <div class="box card rise" style="--i:1">
    <h3>Banner aktif <a href="{{ route('admin.banner.index') }}" class="lnk">Kelola</a></h3>
    @if($banners->isEmpty())
      <p class="mut">Belum ada banner aktif. Beranda mahasiswa tidak menampilkan banner.</p>
    @else
      <div class="banners"><div class="btrack">@foreach($banners as $b)<x-banner :b="$b"/>@endforeach</div>
      @if($banners->count() > 1)<div class="bdots">@foreach($banners as $i => $b)<button type="button" class="{{ $i ? '' : 'on' }}" aria-label="Banner {{ $i + 1 }}"></button>@endforeach</div>@endif</div>
    @endif
  </div>
</div>

<div class="box card rise" style="margin-top:18px">
  <h3>Pesanan terbaru</h3>
  <div class="tblw">
    <table class="tbl">
      <thead><tr><th>Kode</th><th>Mahasiswa</th><th>Kantin</th><th>Status</th><th>Waktu</th><th style="text-align:right">Total</th></tr></thead>
      <tbody>
        @forelse($terbaru as $o)
          <tr>
            <td><b>{{ $o->kode }}</b></td>
            <td>{{ $o->user->name }}</td>
            <td class="mut">{{ $o->kantin_nama }}</td>
            <td><span class="badge {{ ['selesai' => 'g', 'batal' => 'r', 'menunggu_bayar' => 'y', 'diantar' => 'b', 'tiba' => 'g'][$o->status] ?? '' }}">{{ $o->status_label }}</span></td>
            <td class="mut">{{ $o->created_at->diffForHumans() }}</td>
            <td style="text-align:right;font-weight:600">{{ rupiah($o->total) }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="mut" style="text-align:center;padding:30px">Belum ada pesanan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
