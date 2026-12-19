@extends('layouts.panel')
@section('title', $menu->exists ? 'Ubah Menu' : 'Tambah Menu')
@section('heading', $menu->exists ? 'Ubah Menu' : 'Tambah Menu')
@section('actions')<a href="{{ route('kantin.menu.index') }}" class="btn sm ol">Kembali</a>@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $menu->exists ? route('kantin.menu.update', $menu) : route('kantin.menu.store') }}" class="formgrid">
  @csrf
  @if($menu->exists) @method('PUT') @endif
  <div class="box card rise">
    <label class="fld @error('nama') has-err @enderror"><span>Nama menu</span><input name="nama" value="{{ old('nama', $menu->nama) }}" required maxlength="100">@error('nama')<small class="err">{{ $message }}</small>@enderror</label>
    <label class="fld"><span>Deskripsi singkat</span><input name="deskripsi" value="{{ old('deskripsi', $menu->deskripsi) }}" maxlength="255" placeholder="Contoh: Ayam geprek, sambal, nasi"></label>
    <div class="two">
      <label class="fld @error('harga') has-err @enderror"><span>Harga (Rp)</span><input type="number" name="harga" min="500" step="500" value="{{ old('harga', $menu->harga) }}" required>@error('harga')<small class="err">{{ $message }}</small>@enderror</label>
      <label class="fld"><span>Kategori</span><select name="kategori">@foreach(config('fouryou.kategori') as $k)<option @selected(old('kategori', $menu->kategori) === $k)>{{ $k }}</option>@endforeach</select></label>
    </div>
    <div class="fld"><span>Ikon (dipakai jika tidak ada foto)</span>
      <div class="icopick">@foreach(config('fouryou.ikon') as $ic => $lbl)<label title="{{ $lbl }}"><input type="radio" name="ikon" value="{{ $ic }}" @checked(old('ikon', $menu->ikon) === $ic)><x-fi :ic="$ic"/></label>@endforeach</div>
    </div>
    <label class="check"><span class="switch"><input type="checkbox" name="tersedia" value="1" @checked(old('tersedia', $menu->tersedia))><i></i></span> Tersedia untuk dipesan</label>
    <button class="btn" type="submit" style="margin-top:10px">{{ $menu->exists ? 'Simpan perubahan' : 'Tambah menu' }}</button>
  </div>
  <div class="box card rise" style="--i:1">
    <h3>Foto menu <span class="mut">opsional · maks 2 MB</span></h3>
    <label class="drop">
      @if($menu->foto_url)<img src="{{ $menu->foto_url }}" alt="">@endif
      <x-i n="upload"/><span>Klik atau seret foto ke sini</span>
      <input type="file" name="foto" accept="image/*">
    </label>
    @error('foto')<small class="err">{{ $message }}</small>@enderror
    @if($menu->foto)<label class="check"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto saat ini</label>@endif
  </div>
</form>
@endsection
