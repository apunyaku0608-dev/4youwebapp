@extends('layouts.mobile')
@section('title', 'Pre-Order')

@section('screen')
@include('partials.top', ['back' => $dariKeranjang ? route('cart.index') : url()->previous(route('beranda')), 'title' => 'Pre-Order Jam Kuliah'])
<form method="POST" action="{{ route('cart.preorder') }}" class="pad" data-stagger>
  @csrf
  <div><h3 style="font-size:15px;margin-top:6px">Pilih jam ambil</h3><div class="mut" style="margin-bottom:10px">Makanan siap saat jeda kuliah</div></div>
  <div class="jams">
    @foreach($jamList as $jam => $label)
      <label class="opt"><input type="radio" name="jam" value="{{ $jam }}" @checked($po['jam'] === $jam)><span class="jam"><b>{{ jam_label($jam) }}</b><small>{{ $label }}</small></span></label>
    @endforeach
  </div>

  <h3 style="font-size:15px;margin:22px 0 10px">Titik kumpul</h3>
  <div>
    @foreach($titiks as $t)
      <label class="opt"><input type="radio" name="titik" value="{{ $t->id }}" @checked($po['titik_id'] == $t->id)><span class="rad"><i></i><span><b>{{ $t->nama }}</b><span class="mut">{{ $t->keterangan }}</span></span></span></label>
    @endforeach
  </div>

  <div class="info" style="margin:6px 0 18px"><span class="ck"><x-i n="check"/></span><div><b>{{ $jumlahKantin > 1 ? 'Gabung '.$jumlahKantin.' kantin = 1 ongkir' : 'Gabung beberapa kantin = 1 ongkir' }}</b>Ongkir flat {{ rupiah(config('fouryou.biaya_layanan')) }} dalam kampus</div></div>
  <button class="btn" type="submit">{{ $dariKeranjang ? 'Simpan' : 'Lanjut ke Keranjang' }}</button>
</form>
@endsection
