@extends('layouts.mobile')
@section('title', 'Menunggu Verifikasi')

@section('screen')
@php $tolak = $user->status_akun === 'ditolak'; @endphp
<div class="verif {{ $tolak ? 'tolak' : '' }}">
  <div class="vring">
    <span class="vic">
      @if($tolak)<x-i n="x"/>@else<x-i n="clock"/>@endif
    </span>
  </div>
  <h1 class="rise" style="--i:1">{{ $tolak ? 'Pendaftaran belum disetujui' : 'Menunggu verifikasi admin' }}</h1>
  <p class="mut rise" style="--i:2;font-size:14px">
    @if($tolak)
      Admin belum bisa menyetujui akun {{ $user->role === 'kantin' ? 'kantin' : 'kurir' }} kamu. Perbaiki data di bawah lalu ajukan ulang.
    @else
      Data {{ $user->role === 'kantin' ? 'kantin' : 'kurir' }} kamu sedang diperiksa admin 4you. Halaman ini akan terbuka otomatis setelah akunmu disetujui.
    @endif
  </p>
</div>

<div class="pad" data-stagger>
  @if($tolak && $user->alasan_tolak)
    <div class="alasan"><b>Alasan dari admin</b>{{ $user->alasan_tolak }}</div>
  @endif

  <div class="vsteps card">
    <div class="vs done"><i><x-i n="check" sm/></i><div><b>Pendaftaran terkirim</b><span class="mut">{{ $user->created_at->translatedFormat('d M Y, H.i') }}</span></div></div>
    <div class="vs {{ $tolak ? 'bad' : 'now' }}"><i>@if($tolak)<x-i n="x" sm/>@else<span class="dot-live" style="background:#B7791F"></span>@endif</i><div><b>{{ $tolak ? 'Ditolak admin' : 'Diperiksa admin' }}</b><span class="mut">{{ $tolak ? 'Perbaiki data lalu ajukan ulang' : 'Biasanya kurang dari 1×24 jam' }}</span></div></div>
    <div class="vs"><i>3</i><div><b>Akun aktif</b><span class="mut">{{ $user->role === 'kantin' ? 'Kantin tampil di aplikasi & bisa terima pesanan' : 'Bisa mengambil antaran' }}</span></div></div>
  </div>

  @if($tolak)
    <form method="POST" action="{{ route('verifikasi.ulang') }}" class="card" style="padding:16px;margin-top:14px">
      @csrf
      <label class="fld"><span>Nama lengkap</span><input name="name" value="{{ old('name', $user->name) }}" required></label>
      @if($user->role === 'kantin')<label class="fld"><span>Nama kantin / UMKM</span><input name="nama_kantin" value="{{ old('nama_kantin', $user->kantin?->nama) }}" required></label>@endif
      <label class="fld"><span>No. HP / WhatsApp</span><input name="phone" value="{{ old('phone', $user->phone) }}" inputmode="tel"></label>
      <button class="btn" type="submit">Ajukan ulang</button>
    </form>
  @else
    <div class="card" style="padding:14px 16px;margin-top:14px;font-size:13.5px">
      <div class="r1x"><span class="mut">Peran</span><b>{{ \App\Models\User::ROLES[$user->role] }}</b></div>
      @if($user->kantin)<div class="r1x"><span class="mut">Nama kantin</span><b>{{ $user->kantin->nama }}</b></div>@endif
      <div class="r1x"><span class="mut">Nama</span><b>{{ $user->name }}</b></div>
      <div class="r1x"><span class="mut">Email</span><b>{{ $user->email }}</b></div>
      <div class="r1x"><span class="mut">No. HP</span><b>{{ $user->phone ?: '—' }}</b></div>
    </div>
    <a href="{{ route('verifikasi.status') }}" class="btn ol" style="margin-top:14px">Cek status sekarang</a>
  @endif

  <form method="POST" action="{{ route('logout') }}" style="margin-top:10px">
    @csrf
    <button class="btn ghost" type="submit" style="color:var(--mut)"><x-i n="logout" sm/> Keluar</button>
  </form>
</div>
@unless($tolak)
  <span class="hide" data-poll="{{ route('verifikasi.cek') }}" data-tanda="{{ $user->status_akun }}" data-poll-msg="Status verifikasi diperbarui"></span>
@endunless
@endsection
