@extends('layouts.mobile')
@section('title', 'Masuk')

@section('screen')
<div class="auth" data-stagger>
  <a href="{{ route('splash') }}" class="logo"><span>4</span>you</a>
  <div>
    <h1>Masuk ke akunmu</h1>
    <p class="mut" style="font-size:14px;margin:0 0 20px">Satu aplikasi untuk mahasiswa, kurir, kantin, dan admin.</p>
  </div>
  <form method="POST" action="{{ route('login') }}" id="login-form" novalidate>
    @csrf
    <label class="fld @error('email') has-err @enderror"><span>Email</span>
      <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@kampus.ac.id">
      @error('email')<small class="err">{{ $message }}</small>@enderror
    </label>
    <label class="fld"><span>Password</span>
      <div class="pw"><input type="password" name="password" required autocomplete="current-password" placeholder="••••••"><button type="button" class="ib" data-pw aria-label="Tampilkan password"><x-i n="eye" sm/></button></div>
    </label>
    <label class="check"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
    <button class="btn" type="submit" style="margin-top:8px">Masuk</button>
  </form>
  <p class="note" style="font-size:13.5px">Belum punya akun? <a class="lnk" href="{{ route('register') }}">Daftar</a></p>

  <div class="demo card">
    <b style="display:block;margin-bottom:4px">Akun demo (password: <code>password</code>)</b>
    @foreach(['mahasiswa@4you.test' => 'Mahasiswa', 'kurir@4you.test' => 'Kurir', 'kantin@4you.test' => 'Kantin Gedung A', 'admin@4you.test' => 'Admin'] as $email => $role)
      <button type="button" data-demo="{{ $email }}"><span>{{ $role }}</span><span class="mut">{{ $email }}</span></button>
    @endforeach
  </div>
</div>
@endsection
