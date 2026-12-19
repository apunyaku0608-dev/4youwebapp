@extends('layouts.panel', ['baruCount' => $kolom['baru']->count()])
@section('title', 'Pesanan Masuk')
@section('heading', 'Pesanan Masuk')
@section('sub', $kantin->nama.' · '.now()->translatedFormat('l, d F Y'))

@section('actions')
  <form method="POST" action="{{ route('kantin.toggle') }}" data-noload>
    @csrf
    <button type="submit" class="btn sm {{ $kantin->is_open ? 'gr' : 'nv' }}" style="color:#fff">
      @if($kantin->is_open)<span class="dot-live" style="background:#fff"></span> Buka · tutup sementara @else Tutup · buka sekarang @endif
    </button>
  </form>
  <a href="{{ route('kantin.menu.create') }}" class="btn sm"><x-i n="plus" sm/> Menu</a>
@endsection

@section('content')
<div class="stats" data-stagger>
  <div class="stat card hl"><div class="ic"><x-i n="doc"/></div><b data-count="{{ $stat['pesanan'] }}">{{ $stat['pesanan'] }}</b><small>Pesanan hari ini</small></div>
  <div class="stat card"><div class="ic g"><x-i n="wallet"/></div><b data-count="{{ $stat['omzet'] }}" data-money>{{ rupiah($stat['omzet']) }}</b><small>Omzet hari ini</small></div>
  <div class="stat card"><div class="ic b"><x-i n="chart"/></div><b data-count="{{ $stat['bersih'] }}" data-money>{{ rupiah($stat['bersih']) }}</b><small>Pendapatan bersih (komisi {{ config('fouryou.komisi') * 100 }}% = {{ rupiah($stat['komisi']) }})</small></div>
  <div class="stat card"><div class="ic n"><x-i n="grid"/></div><b data-count="{{ $stat['menu'] }}">{{ $stat['menu'] }}</b><small>Menu terdaftar</small></div>
</div>

<div class="kanban">
  @foreach(['baru' => ['Baru masuk', 'var(--or)'], 'disiapkan' => ['Sedang disiapkan', 'var(--yl)'], 'siap' => ['Siap / diantar', 'var(--gr)']] as $key => [$judul, $warna])
    <section class="col">
      <h4><span style="width:10px;height:10px;border-radius:50%;background:{{ $warna }}"></span>{{ $judul }}<span class="n">{{ $kolom[$key]->count() }}</span></h4>
      <div data-stagger>
        @forelse($kolom[$key] as $o)
          <article class="oc card {{ $key === 'baru' ? 'baru' : '' }}">
            <div class="r1"><b>{{ $o->kode }}</b><span class="badge {{ $key === 'siap' ? 'g' : '' }}">{{ $key === 'siap' ? $o->status_label : 'Ambil '.jam_label($o->jam_ambil) }}</span></div>
            <ul>
              @foreach($o->items as $it)
                <li><span>{{ $it->qty }}× {{ $it->nama }}</span><span class="mut">{{ rupiah($it->jumlah) }}</span></li>
              @endforeach
            </ul>
            <div class="meta">
              <span class="badge n"><x-i n="user" sm/> {{ \Illuminate\Support\Str::limit($o->user->name, 16) }}</span>
              <span class="badge n"><x-i n="pin" sm/> {{ $o->titik?->nama }}</span>
              @if($o->kurir)<span class="badge b"><x-i n="bike" sm/> {{ $o->kurir->name }}</span>@endif
            </div>
            @if($key === 'baru')
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <form method="POST" action="{{ route('kantin.terima', $o) }}">@csrf<button class="btn sm" style="width:100%" type="submit">Terima</button></form>
                <form method="POST" action="{{ route('kantin.siap', $o) }}">@csrf<button class="btn sm ol" style="width:100%" type="submit">Langsung siap</button></form>
              </div>
            @elseif($key === 'disiapkan')
              <form method="POST" action="{{ route('kantin.siap', $o) }}">@csrf<button class="btn sm gr" style="width:100%" type="submit"><x-i n="check" sm/> Tandai siap</button></form>
            @else
              <div class="mut">{{ $o->status === 'disiapkan' || $o->status === 'dibayar' ? 'Menunggu kantin lain di pesanan ini' : ($o->kurir ? 'Kurir sudah mengambil' : 'Menunggu kurir mengambil') }}</div>
            @endif
          </article>
        @empty
          <div class="kosong">Tidak ada pesanan</div>
        @endforelse
      </div>
    </section>
  @endforeach
</div>

<div class="grid2" style="margin-top:20px">
  <div class="box card">
    <h3>Menu terlaris <a href="{{ route('kantin.laporan') }}" class="lnk">Lihat laporan</a></h3>
    @forelse($terlaris as $t)
      <div class="lst"><x-fi :ic="$t->ikon" size="s"/><div class="tx"><b>{{ $t->nama }}</b></div><span class="badge">{{ $t->terjual }} terjual</span></div>
    @empty
      <p class="mut">Belum ada penjualan.</p>
    @endforelse
  </div>
  <div class="box card">
    <h3>Alur pesanan</h3>
    <div class="lst"><span class="badge">1</span><div class="tx"><b>Terima</b><span class="mut">Pesanan sudah dibayar mahasiswa</span></div></div>
    <div class="lst"><span class="badge y">2</span><div class="tx"><b>Siapkan</b><span class="mut">Selesaikan sebelum jam ambil</span></div></div>
    <div class="lst"><span class="badge g">3</span><div class="tx"><b>Tandai siap</b><span class="mut">Kurir akan mengambil dan mengantar ke titik kumpul</span></div></div>
  </div>
</div>
<span class="hide" data-poll="{{ route('kantin.cek') }}" data-tanda="{{ $tanda }}" data-poll-msg="Ada pembaruan pesanan!"></span>
@endsection
