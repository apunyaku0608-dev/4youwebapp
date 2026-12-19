@extends('layouts.panel')
@section('title', 'Banner')
@section('heading', 'Banner Beranda')
@section('sub', 'Tinjau permintaan dari kantin, lalu atur banner yang tayang. Seret untuk mengubah urutan.')
@section('actions')<a href="{{ route('admin.banner.create') }}" class="btn sm"><x-i n="plus" sm/> Tambah banner</a>@endsection

@section('content')
@if($permintaan->isNotEmpty())
  <section class="reqbox rise">
    <h3><span class="dot-live" style="background:var(--yl)"></span> Permintaan dari kantin <span class="badge y">{{ $permintaan->count() }} menunggu</span></h3>
    <div class="reqgrid" data-stagger>
      @foreach($permintaan as $b)
        <article class="req card">
          <x-banner :b="$b"/>
          <div class="reqmeta">
            <b>{{ $b->kantin?->nama ?? 'Kantin' }}</b>
            <span class="mut">Diajukan {{ $b->created_at->diffForHumans() }} · {{ $b->durasi_bulan }} bulan · {{ rupiah($b->biaya) }}</span>
            @if($b->catatan)<span class="note-k">“{{ $b->catatan }}”</span>@endif
          </div>
          <div class="vact">
            <form method="POST" action="{{ route('admin.banner.setujui', $b) }}">@csrf<button class="btn sm gr" style="width:100%" type="submit"><x-i n="check" sm/> Setujui &amp; tayangkan</button></form>
            <button type="button" class="btn sm ol" style="width:100%" data-sheet="tolakb-{{ $b->id }}">Tolak</button>
          </div>
        </article>
        <div class="sheet" id="tolakb-{{ $b->id }}" role="dialog" aria-modal="true">
          <form method="POST" action="{{ route('admin.banner.tolak', $b) }}" class="in">
            @csrf
            <div class="grab"></div>
            <div class="sh"><h3>Tolak banner “{{ $b->judul }}”?</h3><button type="button" class="ib" data-close aria-label="Tutup"><x-i n="x"/></button></div>
            <div class="chips" style="padding-top:0">
              @foreach(['Gambar kurang jelas', 'Teks promo menyesatkan', 'Slot banner sedang penuh', 'Pembayaran belum dikonfirmasi'] as $al)
                <button type="button" class="chip" onclick="this.closest('form').alasan.value=this.textContent">{{ $al }}</button>
              @endforeach
            </div>
            <label class="fld"><span>Alasan untuk kantin</span><textarea name="alasan" required maxlength="255"></textarea></label>
            <button class="btn" type="submit" style="background:var(--rd);box-shadow:none">Tolak permintaan</button>
          </form>
        </div>
      @endforeach
    </div>
  </section>
@endif

<h3 class="sech">Banner tayang &amp; terjadwal</h3>
<div class="blist" data-sortable="{{ route('admin.banner.urutan') }}" data-stagger>
  @forelse($banners as $b)
    <div class="brow card {{ $b->aktif ? '' : 'off' }}" draggable="true" data-id="{{ $b->id }}" data-toggle-card style="{{ $b->aktif && !$b->kedaluwarsa ? '' : 'opacity:.65' }}">
      <span class="handle" title="Seret"><x-i n="drag"/></span>
      <span class="badge n" data-urut>{{ $loop->iteration }}</span>
      <div class="thumb"><x-banner :b="$b"/></div>
      <div class="tx">
        <b>{{ $b->judul }}</b>
        <div class="mut">{{ $b->subjudul ?: '—' }}</div>
        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:4px">
          @if($b->kantin)<span class="badge g"><x-i n="store" sm/> {{ $b->kantin->nama }}</span>@else<span class="badge n">Admin</span>@endif
          @if($b->berakhir_at)<span class="badge {{ $b->kedaluwarsa ? 'r' : 'b' }}">{{ $b->kedaluwarsa ? 'Berakhir' : 'Sampai' }} {{ $b->berakhir_at->translatedFormat('d M Y') }}</span>@endif
        </div>
      </div>
      <label class="check" style="min-height:0;font-size:12.5px;gap:8px"><span data-toggle-label>{{ $b->aktif ? 'Aktif' : 'Nonaktif' }}</span>
        <span class="switch"><input type="checkbox" @checked($b->aktif) data-toggle-url="{{ route('admin.banner.toggle', $b) }}" data-msg-on="Banner ditampilkan" data-msg-off="Banner disembunyikan" aria-label="Tampilkan banner {{ $b->judul }}"><i></i></span>
      </label>
      <div class="rowact">
        <a href="{{ route('admin.banner.edit', $b) }}" class="ibtn" aria-label="Ubah"><x-i n="edit" sm/></a>
        <form method="POST" action="{{ route('admin.banner.destroy', $b) }}" data-confirm="Hapus banner “{{ $b->judul }}”?">@csrf @method('DELETE')<button type="submit" class="ibtn del" aria-label="Hapus"><x-i n="trash" sm/></button></form>
      </div>
    </div>
  @empty
    <div class="empty card"><x-fi ic="promo"/><p>Belum ada banner.</p><a href="{{ route('admin.banner.create') }}" class="btn inline" style="margin:0 auto">Buat banner pertama</a></div>
  @endforelse
</div>

@if($ditolak->isNotEmpty())
  <h3 class="sech">Riwayat permintaan ditolak</h3>
  <div class="box card">
    @foreach($ditolak as $b)
      <div class="lst"><x-fi :ic="$b->ikon" size="s"/><div class="tx"><b>{{ $b->judul }}</b><span class="mut">{{ $b->kantin?->nama }} · {{ $b->alasan_tolak }}</span></div><span class="mut">{{ $b->updated_at->translatedFormat('d M') }}</span></div>
    @endforeach
  </div>
@endif
@endsection
