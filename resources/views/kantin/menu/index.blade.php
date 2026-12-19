@extends('layouts.panel')
@section('title', 'Menu')
@section('heading', 'Menu Kantin')
@section('sub', $menus->count().' menu · '.$menus->where('tersedia', true)->count().' tersedia')
@section('actions')<a href="{{ route('kantin.menu.create') }}" class="btn sm"><x-i n="plus" sm/> Tambah menu</a>@endsection

@section('content')
<div class="chips" data-filter-group="#mgrid" style="padding-top:0;margin-bottom:12px">
  @foreach(['Semua', ...config('fouryou.kategori')] as $c)<button type="button" class="chip {{ $loop->first ? 'on' : '' }}" data-filter="{{ $c }}">{{ $c }}</button>@endforeach
</div>
<div class="mgrid" id="mgrid" data-stagger>
  @forelse($menus as $m)
    <div class="mcard card lift {{ $m->tersedia ? '' : 'off' }}" data-cat="{{ $m->kategori }}" data-toggle-card>
      <div class="tp"><x-fi :ic="$m->ikon" :foto="$m->foto_url" size="lg"/><div><b>{{ $m->nama }}</b><span class="mut">{{ $m->kategori }}</span></div></div>
      <div class="mut" style="min-height:20px">{{ $m->deskripsi }}</div>
      <div class="bt">
        <span class="price">{{ rupiah($m->harga) }}</span>
        <label class="check" style="min-height:0;gap:8px;font-size:12px"><span data-toggle-label>{{ $m->tersedia ? 'Tersedia' : 'Habis' }}</span>
          <span class="switch"><input type="checkbox" @checked($m->tersedia) data-toggle-url="{{ route('kantin.menu.toggle', $m) }}" data-on="Tersedia" data-off="Habis" data-msg-on="{{ $m->nama }} tersedia lagi" data-msg-off="{{ $m->nama }} ditandai habis" aria-label="Ketersediaan {{ $m->nama }}"><i></i></span>
        </label>
      </div>
      <div class="rowact" style="justify-content:flex-start">
        <a href="{{ route('kantin.menu.edit', $m) }}" class="ibtn" aria-label="Ubah"><x-i n="edit" sm/></a>
        <form method="POST" action="{{ route('kantin.menu.destroy', $m) }}" data-confirm="Hapus menu {{ $m->nama }}?">@csrf @method('DELETE')<button class="ibtn del" type="submit" aria-label="Hapus"><x-i n="trash" sm/></button></form>
      </div>
    </div>
  @empty
    <div class="empty card" style="grid-column:1/-1"><x-fi ic="bowl"/><p>Belum ada menu. Tambahkan menu pertamamu.</p><a href="{{ route('kantin.menu.create') }}" class="btn inline" style="margin:0 auto">Tambah menu</a></div>
  @endforelse
</div>
<div class="empty hide" data-filter-empty>Belum ada menu di kategori ini.</div>
@endsection
