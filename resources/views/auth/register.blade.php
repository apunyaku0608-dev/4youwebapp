@extends('layouts.mobile')
@section('title', 'Daftar')

@section('screen')
@include('partials.top', ['back' => route('splash'), 'title' => 'Buat Akun'])
<div class="auth" style="padding-top:6px">
  <form method="POST" action="{{ route('register') }}" novalidate>
    @csrf
    <span style="display:block;font-size:13px;font-weight:600;margin-bottom:8px">Daftar sebagai</span>
    <div class="roles" data-roles>
      @foreach(['mahasiswa' => ['user', 'Mahasiswa'], 'kurir' => ['bike', 'Kurir'], 'kantin' => ['store', 'Kantin/UMKM']] as $val => [$ic, $lbl])
        <label><input type="radio" name="role" value="{{ $val }}" @checked(old('role', 'mahasiswa') === $val)><span><x-i :n="$ic"/>{{ $lbl }}</span></label>
      @endforeach
    </div>

    <div data-stagger>
      <label class="fld @error('name') has-err @enderror"><span>Nama lengkap</span><input name="name" value="{{ old('name') }}" required autocomplete="name">@error('name')<small class="err">{{ $message }}</small>@enderror</label>
      <label class="fld hide" data-for-role="kantin"><span>Nama kantin / UMKM</span><input name="nama_kantin" value="{{ old('nama_kantin') }}" placeholder="Contoh: Warung Bu Siti">@error('nama_kantin')<small class="err">{{ $message }}</small>@enderror</label>
      <label class="fld hide" data-for-role="mahasiswa"><span>NIM (opsional)</span><input name="nim" value="{{ old('nim') }}" inputmode="numeric"></label>
      <label class="fld @error('email') has-err @enderror"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<small class="err">{{ $message }}</small>@enderror</label>
      <label class="fld"><span>No. HP / WhatsApp</span><input name="phone" value="{{ old('phone') }}" inputmode="tel" placeholder="08xxxxxxxxxx"></label>
      <div class="two">
        <label class="fld @error('password') has-err @enderror"><span>Password</span><input type="password" name="password" required autocomplete="new-password">@error('password')<small class="err">{{ $message }}</small>@enderror</label>
        <label class="fld"><span>Ulangi password</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label>
      </div>
      <div class="info hide" data-for-role="kurir,kantin" style="margin:0 0 14px;background:#FFF4DE;color:#B7791F"><span class="ck" style="background:#B7791F"><x-i n="clock"/></span><div><b>Perlu verifikasi admin</b>Akun kurir dan kantin bisa dipakai setelah data kamu diperiksa dan disetujui admin 4you.</div></div>
      <button class="btn" type="submit">Daftar &amp; Masuk</button>
      <p class="note" style="font-size:13.5px">Sudah punya akun? <a class="lnk" href="{{ route('login') }}">Masuk</a></p>
    </div>
  </form>
</div>
@endsection
