{{-- Kartu tugas kurir. $o = order, $mode = tersedia|aktif|riwayat --}}
<div class="job card {{ $mode === 'aktif' ? '' : 'lift' }}">
  <div class="r1">
    <div><b>{{ $o->kode }}</b><div class="mut">{{ $o->user->name }} · {{ $o->items->sum('qty') }} item</div></div>
    @if($mode === 'tersedia')
      <span class="badge">+{{ rupiah($o->biaya_layanan) }}</span>
    @elseif($mode === 'aktif')
      <span class="badge {{ $o->status === 'tiba' ? 'g' : 'b' }}">{{ $o->status_label }}</span>
    @else
      <span class="badge g">Selesai</span>
    @endif
  </div>
  <div class="rute">
    <i style="background:var(--or)"></i><span><b>Ambil:</b> {{ $o->kantin_nama }}</span>
    <span class="ln"></span><span></span>
    <i style="background:var(--bl)"></i><span><b>Antar:</b> {{ $o->titik?->nama }} · jam {{ jam_label($o->jam_ambil) }}</span>
  </div>
  <div class="mut" style="margin:-4px 0 10px">{{ $o->items->map(fn ($i) => $i->qty.'× '.$i->nama)->implode(', ') }}</div>

  @if($mode === 'tersedia')
    <form method="POST" action="{{ route('kurir.ambil', $o) }}">@csrf<button class="btn" type="submit"><x-i n="bike" sm/> Ambil Antaran</button></form>
  @elseif($mode === 'aktif')
    @if($o->status === 'diantar')
      <div class="act">
        @if($o->user->phone)<span class="btn ol sm" style="flex:1"><x-i n="phone" sm/> {{ $o->user->phone }}</span>@endif
        <form method="POST" action="{{ route('kurir.tiba', $o) }}" style="flex:1">@csrf<button class="btn bl sm" style="width:100%" type="submit"><x-i n="pin" sm/> Sudah Tiba</button></form>
      </div>
    @endif
    <form method="POST" action="{{ route('kurir.selesai', $o) }}" class="kodein" @if(session('salah') === $o->id) data-shake @endif>
      @csrf
      <input name="kode" placeholder="Kode ambil" autocomplete="off" required aria-label="Kode ambil dari mahasiswa">
      <button class="btn gr sm" type="submit" style="min-height:48px">Selesai</button>
    </form>
  @else
    <div class="mut">Selesai {{ $o->selesai_at?->translatedFormat('d M Y, H.i') }}</div>
  @endif
</div>
