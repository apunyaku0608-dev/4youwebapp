@extends('layouts.panel')
@section('title', 'Tambah Akun')
@section('heading', 'Tambah Akun')
@section('sub', 'Buat akun kurir, kantin, mahasiswa, atau admin baru')
@section('actions')<a href="{{ route('admin.user.index') }}" class="btn sm ol">Kembali</a>@endsection

@section('content')
<form method="POST" action="{{ route('admin.user.store') }}" class="box card rise" style="max-width:640px">
  @csrf
  <span style="display:block;font-size:13px;font-weight:600;margin-bottom:8px">Peran</span>
  <div class="roles" data-roles style="grid-template-columns:repeat(4,minmax(0,1fr))">
    @foreach(['mahasiswa' => 'user', 'kurir' => 'bike', 'kantin' => 'store', 'admin' => 'grid'] as $r => $ic)
      <label><input type="radio" name="role" value="{{ $r }}" @checked(old('role', 'kurir') === $r)><span><x-i :n="$ic"/>{{ ucfirst($r) }}</span></label>
    @endforeach
  </div>
  <label class="fld @error('name') has-err @enderror"><span>Nama</span><input name="name" value="{{ old('name') }}" required>@error('name')<small class="err">{{ $message }}</small>@enderror</label>
  <label class="fld hide" data-for-role="kantin"><span>Nama kantin / UMKM</span><input name="nama_kantin" value="{{ old('nama_kantin') }}">@error('nama_kantin')<small class="err">{{ $message }}</small>@enderror</label>
  <div class="two">
    <label class="fld @error('email') has-err @enderror"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" required>@error('email')<small class="err">{{ $message }}</small>@enderror</label>
    <label class="fld"><span>No. HP</span><input name="phone" value="{{ old('phone') }}"></label>
  </div>
  <label class="fld @error('password') has-err @enderror"><span>Password awal</span><input name="password" value="{{ old('password', 'password') }}" required minlength="6">@error('password')<small class="err">{{ $message }}</small>@enderror</label>
  <button class="btn" type="submit">Buat akun</button>
</form>
@endsection
