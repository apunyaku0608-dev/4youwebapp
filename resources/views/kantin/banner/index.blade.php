@extends('layouts.panel')
@section('title', 'Banner Promosi')
@section('heading', 'Banner Promosi')
@section('sub', 'Ajukan banner di beranda aplikasi. Admin akan meninjau sebelum banner tayang.')
@section('actions')<a href="{{ route('kantin.banner.create') }}" class="btn sm"><x-i n="plus" sm/> Ajukan banner</a>@endsection

@section('content')
<div class="promo-info card rise">
  <x-fi ic="promo" size="lg"/>
  <div style="flex:1"><b>Tampil di beranda semua mahasiswa</b><span class="mut">Biaya iklan {{ rupiah(config('fouryou.harga_banner')) }} per bulan. Banner yang disetujui langsung tayang dan tautannya mengarah ke halaman menu kantinmu.</span></div>
</div>

<div class="blist" data-stagger style="margin-top:16px">
  @forelse($banners as $b)
    @php
      $st = $b->status === 'disetujui' && $b->kedaluwarsa ? 'selesai' : $b->status;
      $warna = ['menunggu' => 'y', 'disetujui' => 'g', 'ditolak' => 'r', 'selesai' => 'n'][$st];
      $label = ['menunggu' => 'Menunggu persetujuan', 'disetujui' => ($b->aktif ? 'Tayang' : 'Disetujui · disembunyikan admin'), 'ditolak' => 'Ditolak', 'selesai' => 'Masa tayang selesai'][$st];
    @endphp
    <div class="brow card">
      <div class="thumb"><x-banner :b="$b"/></div>
      <div class="tx">
        <b>{{ $b->judul }}</b>
        <div class="mut">Diajukan {{ $b->created_at->translatedFormat('d M Y') }} · {{ $b->durasi_bulan }} bulan · {{ rupiah($b->biaya) }}</div>
        @if($b->status === 'disetujui' && $b->berakhir_at)<div class="mut">Tayang sampai {{ $b->berakhir_at->translatedFormat('d M Y') }}</div>@endif
        @if($b->status === 'ditolak' && $b->alasan_tolak)<div class="mut" style="color:var(--rd)">Alasan: {{ $b->alasan_tolak }}</div>@endif
      </div>
      <span class="badge {{ $warna }}">{{ $label }}</span>
      @if($b->status !== 'disetujui')
        <form method="POST" action="{{ route('kantin.banner.destroy', $b) }}" data-confirm="{{ $b->status === 'menunggu' ? 'Batalkan pengajuan banner ini?' : 'Hapus pengajuan ini?' }}">@csrf @method('DELETE')<button class="ibtn del" type="submit" aria-label="Hapus"><x-i n="trash" sm/></button></form>
      @endif
    </div>
  @empty
    <div class="empty card"><x-fi ic="promo"/><p>Belum ada pengajuan banner. Promosikan menu andalanmu di beranda 4you.</p><a href="{{ route('kantin.banner.create') }}" class="btn inline" style="margin:0 auto">Ajukan banner pertama</a></div>
  @endforelse
</div>
@endsection
