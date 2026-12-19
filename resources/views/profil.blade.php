@extends('layouts.mobile')
@section('title', 'Profil')

@section('screen')
<div class="hd"><h2>Profil</h2></div>
<div class="pad">
  <div class="pf card rise">
    <span class="av">{{ $user->inisial }}</span>
    <div><b style="font-size:17px;display:block">{{ $user->name }}</b><span class="mut" style="color:#fff;opacity:.85">{{ $user->email }}</span><div style="margin-top:4px"><span class="badge">{{ $user->role === 'kurir' ? 'Kurir 4you' : ($user->is_gold ? 'Member Gold' : 'Mahasiswa') }}</span></div></div>
  </div>

  <div class="stat2 rise" style="--i:1">
    <div class="card"><span class="mut">{{ $stat['label'] }}</span><b data-count="{{ $stat['jumlah'] }}">{{ $stat['jumlah'] }}</b></div>
    <div class="card"><span class="mut">{{ $user->role === 'kurir' ? 'Total pendapatan' : 'Total belanja' }}</span><b data-count="{{ $stat['uang'] }}" data-money>{{ rupiah($stat['uang']) }}</b></div>
  </div>

  <form method="POST" action="{{ route('profil') }}" class="rise" style="--i:2">
    @csrf @method('PUT')
    <label class="fld"><span>Nama</span><input name="name" value="{{ old('name', $user->name) }}" required></label>
    <label class="fld"><span>No. HP / WhatsApp</span><input name="phone" value="{{ old('phone', $user->phone) }}" inputmode="tel"></label>
    @if($user->role === 'mahasiswa')
      <label class="fld"><span>NIM</span><input name="nim" value="{{ old('nim', $user->nim) }}" inputmode="numeric"></label>
    @endif
    <div class="two">
      <label class="fld"><span>Password baru</span><input type="password" name="password" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah"></label>
      <label class="fld"><span>Ulangi password</span><input type="password" name="password_confirmation" autocomplete="new-password"></label>
    </div>
    <button class="btn" type="submit">Simpan Profil</button>
  </form>

  <form method="POST" action="{{ route('logout') }}" data-confirm="Keluar dari akun ini?" style="margin-top:12px">
    @csrf
    <button class="btn ol" type="submit"><x-i n="logout" sm/> Keluar</button>
  </form>
</div>
@endsection

@section('nav') @include($user->role === 'kurir' ? 'partials.nav-kurir' : 'partials.nav-mahasiswa') @endsection
