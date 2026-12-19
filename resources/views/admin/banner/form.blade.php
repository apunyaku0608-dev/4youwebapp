@extends('layouts.panel')
@section('title', $banner->exists ? 'Ubah Banner' : 'Banner Baru')
@section('heading', $banner->exists ? 'Ubah Banner' : 'Banner Baru')
@section('sub', 'Pratinjau di kanan berubah langsung saat kamu mengetik.')
@section('actions')<a href="{{ route('admin.banner.index') }}" class="btn sm ol">Kembali</a>@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banner.update', $banner) : route('admin.banner.store') }}" class="formgrid" data-banner-form>
  @csrf
  @if($banner->exists) @method('PUT') @endif
  <div class="box card rise">
    <label class="fld @error('judul') has-err @enderror"><span>Judul</span><input name="judul" value="{{ old('judul', $banner->judul) }}" maxlength="60" required>@error('judul')<small class="err">{{ $message }}</small>@enderror</label>
    <label class="fld"><span>Subjudul</span><input name="subjudul" value="{{ old('subjudul', $banner->subjudul) }}" maxlength="120"></label>
    <div class="two">
      <label class="fld"><span>Teks tombol</span><input name="label" value="{{ old('label', $banner->label) }}" maxlength="40" placeholder="Contoh: Daftar"></label>
      <label class="fld"><span>Tautan (opsional)</span><input name="tautan" value="{{ old('tautan', $banner->tautan) }}" placeholder="/kantin/1 atau https://…"></label>
    </div>
    <div class="two">
      <div class="fld"><span>Warna awal</span><div class="colorin"><input type="color" name="warna_dari" value="{{ old('warna_dari', $banner->warna_dari) }}"><input type="text" data-color="warna_dari" value="{{ strtoupper(old('warna_dari', $banner->warna_dari)) }}" maxlength="7" aria-label="Kode warna awal"></div></div>
      <div class="fld"><span>Warna akhir</span><div class="colorin"><input type="color" name="warna_ke" value="{{ old('warna_ke', $banner->warna_ke) }}"><input type="text" data-color="warna_ke" value="{{ strtoupper(old('warna_ke', $banner->warna_ke)) }}" maxlength="7" aria-label="Kode warna akhir"></div></div>
    </div>
    <div class="swatches" aria-label="Preset warna">
      @foreach(['#E8743B,#F39A5F', '#2FA65A,#6CCB8C', '#1B1F3B,#3D4A8A', '#3D7FE0,#7AB0FF', '#E5484D,#FF8A8E', '#6E3FC9,#A57BFF'] as $sw)
        @php [$a, $z] = explode(',', $sw); @endphp
        <button type="button" data-swatch="{{ $sw }}" style="background:linear-gradient(135deg,{{ $a }},{{ $z }})" aria-label="Preset {{ $a }}"></button>
      @endforeach
    </div>
    <div class="fld"><span>Ikon</span>
      <div class="icopick">@foreach(config('fouryou.ikon') as $ic => $lbl)<label title="{{ $lbl }}"><input type="radio" name="ikon" value="{{ $ic }}" @checked(old('ikon', $banner->ikon) === $ic)><x-fi :ic="$ic"/></label>@endforeach</div>
    </div>
    <div class="fld"><span>Gambar latar (opsional, menggantikan gradasi & ikon)</span>
      <label class="drop">@if($banner->gambar_url)<img src="{{ $banner->gambar_url }}" alt="">@endif<x-i n="upload"/><span>Klik atau seret gambar · rasio lebar, maks 3 MB</span><input type="file" name="gambar" accept="image/*"></label>
      @error('gambar')<small class="err">{{ $message }}</small>@enderror
      @if($banner->gambar)<label class="check"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar saat ini</label>@endif
    </div>
    <div class="two">
      <label class="fld"><span>Urutan</span><input type="number" name="urutan" min="0" value="{{ old('urutan', $banner->urutan) }}"></label>
      <label class="check" style="align-self:end;min-height:48px"><span class="switch"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $banner->aktif))><i></i></span> Tampilkan di beranda</label>
    </div>
    <button class="btn" type="submit" style="margin-top:6px">{{ $banner->exists ? 'Simpan perubahan' : 'Terbitkan banner' }}</button>
  </div>

  <div class="mock rise" style="--i:1">
    <div class="ph">
      <div class="bar"></div>
      <b style="font-size:15px">Kampus Unpam</b><div class="mut" style="margin-bottom:10px">Antar ke titik kumpul</div>
      <div class="fake"></div>
      <div class="banner {{ $banner->gambar_url ? 'img' : '' }}" data-preview data-preview-img style="{{ $banner->gambar_url ? "background-image:url('{$banner->gambar_url}')" : '' }}">
        <div style="flex:1"><h3 data-pv="judul">{{ $banner->judul }}</h3><p data-pv="subjudul">{{ $banner->subjudul }}</p><span class="pill" data-pv="label">{{ $banner->label }}</span></div>
        <div class="ring"><span><svg><use data-pv="ikon" href="#f-{{ $banner->ikon }}"/></svg></span></div>
      </div>
      <div class="fake2"><i></i><i></i><i></i><i></i></div>
    </div>
    <p class="note">Pratinjau tampilan di HP mahasiswa</p>
  </div>
</form>
@endsection
