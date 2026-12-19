@extends('layouts.panel')
@section('title', 'Ajukan Banner')
@section('heading', 'Ajukan Banner')
@section('sub', 'Pratinjau di kanan berubah langsung. Admin akan meninjau pengajuanmu.')
@section('actions')<a href="{{ route('kantin.banner.index') }}" class="btn sm ol">Kembali</a>@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ route('kantin.banner.store') }}" class="formgrid" data-banner-form>
  @csrf
  <div class="box card rise">
    <label class="fld @error('judul') has-err @enderror"><span>Judul promo</span><input name="judul" value="{{ old('judul', $banner->judul) }}" maxlength="60" required>@error('judul')<small class="err">{{ $message }}</small>@enderror</label>
    <label class="fld"><span>Keterangan</span><input name="subjudul" value="{{ old('subjudul', $banner->subjudul) }}" maxlength="120"></label>
    <label class="fld"><span>Teks tombol</span><input name="label" value="{{ old('label', $banner->label) }}" maxlength="40"></label>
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
    <div class="fld"><span>Gambar latar (opsional)</span>
      <label class="drop"><x-i n="upload"/><span>Klik atau seret foto menu · rasio lebar, maks 3 MB</span><input type="file" name="gambar" accept="image/*"></label>
      @error('gambar')<small class="err">{{ $message }}</small>@enderror
    </div>
    <div class="fld"><span>Durasi tayang</span>
      <div class="jams">
        @foreach([1, 2, 3] as $d)
          <label class="opt"><input type="radio" name="durasi_bulan" value="{{ $d }}" @checked((int) old('durasi_bulan', $banner->durasi_bulan) === $d)><span class="jam"><b>{{ $d }} bln</b><small>{{ rupiah(config('fouryou.harga_banner') * $d) }}</small></span></label>
        @endforeach
      </div>
    </div>
    <label class="fld"><span>Catatan untuk admin (opsional)</span><textarea name="catatan" maxlength="255" placeholder="Mis. promo berlaku selama UAS">{{ old('catatan') }}</textarea></label>
    <button class="btn" type="submit">Kirim pengajuan</button>
    <p class="note">Pembayaran iklan dikonfirmasi admin setelah pengajuan disetujui (demo).</p>
  </div>

  <div class="mock rise" style="--i:1">
    <div class="ph">
      <div class="bar"></div>
      <b style="font-size:15px">Kampus Unpam</b><div class="mut" style="margin-bottom:10px">Antar ke titik kumpul</div>
      <div class="fake"></div>
      <div class="banner" data-preview data-preview-img>
        <div style="flex:1"><h3 data-pv="judul">{{ $banner->judul }}</h3><p data-pv="subjudul">{{ $banner->subjudul }}</p><span class="pill" data-pv="label">{{ $banner->label }}</span></div>
        <div class="ring"><span><svg><use data-pv="ikon" href="#f-{{ $banner->ikon }}"/></svg></span></div>
      </div>
      <div class="fake2"><i></i><i></i><i></i><i></i></div>
    </div>
    <p class="note">Pratinjau tampilan di HP mahasiswa</p>
  </div>
</form>
@endsection
