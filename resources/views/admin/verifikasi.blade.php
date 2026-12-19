@extends('layouts.panel')
@section('title', 'Verifikasi Akun')
@section('heading', 'Verifikasi Akun')
@section('sub', 'Akun kantin dan kurir baru harus disetujui sebelum bisa dipakai.')

@section('content')
<div class="tabs" style="max-width:520px">
  @foreach(['menunggu' => 'Menunggu', 'aktif' => 'Disetujui', 'ditolak' => 'Ditolak'] as $k => $label)
    <a href="{{ route('admin.verifikasi.index', ['tab' => $k]) }}" class="{{ $tab === $k ? 'on' : '' }}">{{ $label }} <span class="mut">{{ $jumlah[$k] ?? 0 }}</span></a>
  @endforeach
</div>

<div class="vgrid" data-stagger>
  @forelse($users as $u)
    <article class="vcard card">
      <div class="vtop">
        <span class="av {{ $u->role }}">@if($u->role === 'kantin')<x-i n="store"/>@else<x-i n="bike"/>@endif</span>
        <div style="flex:1">
          <b>{{ $u->role === 'kantin' ? ($u->kantin->nama ?? $u->name) : $u->name }}</b>
          <span class="badge {{ $u->role === 'kantin' ? 'g' : 'b' }}">{{ $u->role === 'kantin' ? 'Kantin / UMKM' : 'Kurir' }}</span>
        </div>
      </div>
      <dl>
        @if($u->role === 'kantin')<dt>Pemilik</dt><dd>{{ $u->name }}</dd>@endif
        <dt>Email</dt><dd>{{ $u->email }}</dd>
        <dt>No. HP</dt><dd>{{ $u->phone ?: '—' }}</dd>
        <dt>Daftar</dt><dd>{{ $u->created_at->translatedFormat('d M Y, H.i') }} · {{ $u->created_at->diffForHumans() }}</dd>
        @if($u->status_akun === 'aktif' && $u->diverifikasi_at)<dt>Disetujui</dt><dd>{{ $u->diverifikasi_at->translatedFormat('d M Y, H.i') }}</dd>@endif
        @if($u->status_akun === 'ditolak')<dt>Alasan</dt><dd style="color:var(--rd)">{{ $u->alasan_tolak }}</dd>@endif
      </dl>
      @if($u->status_akun !== 'aktif')
        <div class="vact">
          <form method="POST" action="{{ route('admin.verifikasi.terima', $u) }}">@csrf<button class="btn sm gr" style="width:100%" type="submit"><x-i n="check" sm/> Setujui</button></form>
          @if($u->status_akun === 'menunggu')
            <button type="button" class="btn sm ol" style="width:100%" data-sheet="tolak-{{ $u->id }}">Tolak</button>
          @endif
        </div>
      @endif
    </article>
    @if($u->status_akun === 'menunggu')
      <div class="sheet" id="tolak-{{ $u->id }}" role="dialog" aria-modal="true">
        <form method="POST" action="{{ route('admin.verifikasi.tolak', $u) }}" class="in">
          @csrf
          <div class="grab"></div>
          <div class="sh"><h3>Tolak {{ $u->role === 'kantin' ? ($u->kantin->nama ?? $u->name) : $u->name }}?</h3><button type="button" class="ib" data-close aria-label="Tutup"><x-i n="x"/></button></div>
          <p class="mut" style="font-size:14px">Alasan ini ditampilkan ke pendaftar agar bisa memperbaiki data lalu mengajukan ulang.</p>
          <div class="chips" style="padding-top:0">
            @foreach(['Data kontak tidak bisa dihubungi', 'Nama kantin tidak sesuai', 'Lokasi di luar area layanan', 'Dokumen/identitas belum lengkap'] as $al)
              <button type="button" class="chip" onclick="this.closest('form').alasan.value=this.textContent">{{ $al }}</button>
            @endforeach
          </div>
          <label class="fld"><span>Alasan penolakan</span><textarea name="alasan" required maxlength="255" placeholder="Tulis alasan singkat"></textarea></label>
          <button class="btn" type="submit" style="background:var(--rd);box-shadow:none">Tolak pendaftaran</button>
        </form>
      </div>
    @endif
  @empty
    <div class="empty card" style="grid-column:1/-1"><x-fi ic="promo"/><p>{{ $tab === 'menunggu' ? 'Tidak ada pendaftaran yang menunggu. Mantap!' : 'Belum ada data.' }}</p></div>
  @endforelse
</div>
@endsection
