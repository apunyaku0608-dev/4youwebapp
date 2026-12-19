@extends('layouts.panel')
@section('title', 'Profil Kantin')
@section('heading', 'Profil Kantin')
@section('sub', 'Info ini tampil di aplikasi mahasiswa')

@section('content')
<form method="POST" action="{{ route('kantin.profil') }}" class="formgrid">
  @csrf @method('PUT')
  <div class="box card rise">
    <label class="fld"><span>Nama kantin</span><input name="nama" value="{{ old('nama', $kantin->nama) }}" required></label>
    <label class="fld"><span>Lokasi</span><input name="lokasi" value="{{ old('lokasi', $kantin->lokasi) }}" required placeholder="Dalam kampus / Sekitar kampus"></label>
    <div class="two">
      <label class="fld"><span>Jam buka</span><input type="time" name="jam_buka" value="{{ old('jam_buka', $kantin->jam_buka) }}" required></label>
      <label class="fld"><span>Jam tutup</span><input type="time" name="jam_tutup" value="{{ old('jam_tutup', $kantin->jam_tutup) }}" required></label>
    </div>
    <div class="fld"><span>Ikon kantin</span>
      <div class="icopick">@foreach(config('fouryou.ikon') as $ic => $lbl)<label title="{{ $lbl }}"><input type="radio" name="ikon" value="{{ $ic }}" @checked(old('ikon', $kantin->ikon) === $ic)><x-fi :ic="$ic"/></label>@endforeach</div>
    </div>
    <button class="btn" type="submit">Simpan</button>
  </div>
  <div class="box card rise" style="--i:1">
    <h3>Pratinjau di aplikasi</h3>
    <div class="krow card" style="margin:0"><x-fi :ic="$kantin->ikon"/><div style="flex:1"><b>{{ $kantin->nama }}</b><span class="mut"><span class="star">★</span> {{ number_format($kantin->rating, 1, ',', '') }} • {{ $kantin->lokasi }}</span></div><span class="badge {{ $kantin->is_open ? '' : 'n' }}">{{ $kantin->is_open ? 'Buka' : 'Tutup' }}</span></div>
    <p class="mut" style="margin-top:14px">Komisi aplikasi {{ config('fouryou.komisi') * 100 }}% dari penjualan. Rating dihitung otomatis.</p>
  </div>
</form>
@endsection
