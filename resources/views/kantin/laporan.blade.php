@extends('layouts.panel')
@section('title', 'Laporan')
@section('heading', 'Laporan Penjualan')
@section('sub', $dari->translatedFormat('d M').' – '.$sampai->translatedFormat('d M Y'))
@section('actions')
  <form method="GET" class="toolbar" style="margin:0" data-noload>
    <input type="date" name="dari" class="inp" style="width:auto" value="{{ $dari->toDateString() }}" aria-label="Dari tanggal">
    <input type="date" name="sampai" class="inp" style="width:auto" value="{{ $sampai->toDateString() }}" aria-label="Sampai tanggal">
    <button class="btn sm nv" type="submit">Terapkan</button>
  </form>
@endsection

@section('content')
@php $max = max(1, max(array_column($hari, 'omzet'))); $komisi = (int) round($total * config('fouryou.komisi')); @endphp
<div class="stats" data-stagger>
  <div class="stat card hl"><div class="ic"><x-i n="wallet"/></div><b data-count="{{ $total }}" data-money>{{ rupiah($total) }}</b><small>Omzet periode ini</small></div>
  <div class="stat card"><div class="ic"><x-i n="tag"/></div><b data-count="{{ $komisi }}" data-money>{{ rupiah($komisi) }}</b><small>Komisi aplikasi {{ config('fouryou.komisi') * 100 }}%</small></div>
  <div class="stat card"><div class="ic g"><x-i n="chart"/></div><b data-count="{{ $total - $komisi }}" data-money>{{ rupiah($total - $komisi) }}</b><small>Pendapatan bersih</small></div>
  <div class="stat card"><div class="ic b"><x-i n="doc"/></div><b data-count="{{ array_sum(array_column($hari, 'pesanan')) }}">{{ array_sum(array_column($hari, 'pesanan')) }}</b><small>Pesanan</small></div>
</div>
<div class="box card rise" style="margin-bottom:18px">
  <h3>Omzet harian</h3>
  <div class="bars" style="{{ count($hari) > 14 ? 'overflow-x:auto' : '' }}">
    @foreach($hari as $i => $h)
      <div class="b {{ $h['tgl']->isToday() ? 'today' : '' }}" style="{{ count($hari) > 14 ? 'min-width:34px' : '' }}">
        <i style="height:{{ max(2, $h['omzet'] / $max * 100) }}%;--i:{{ $i }}">@if($h['omzet'])<span>{{ $h['omzet'] >= 1000 ? round($h['omzet'] / 1000).'rb' : $h['omzet'] }}</span>@endif</i>
        <small>{{ $h['tgl']->translatedFormat('d/m') }}</small>
      </div>
    @endforeach
  </div>
</div>
<div class="box card rise">
  <h3>Rincian pesanan</h3>
  <div class="tblw">
    <table class="tbl">
      <thead><tr><th>Kode</th><th>Waktu</th><th>Item</th><th>Status</th><th style="text-align:right">Jumlah</th></tr></thead>
      <tbody>
        @forelse($riwayat as $o)
          <tr><td><b>{{ $o->kode }}</b></td><td class="mut">{{ $o->paid_at->translatedFormat('d M, H.i') }}</td><td>{{ $o->items->map(fn ($i) => $i->qty.'× '.$i->nama)->implode(', ') }}</td><td><span class="badge {{ $o->status === 'selesai' ? 'g' : '' }}">{{ $o->status_label }}</span></td><td style="text-align:right;font-weight:600">{{ rupiah($o->items->sum('jumlah')) }}</td></tr>
        @empty
          <tr><td colspan="5" class="mut" style="text-align:center;padding:30px">Belum ada pesanan pada periode ini.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
