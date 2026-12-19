@extends('layouts.mobile')
@section('title', 'Keranjang')

@section('screen')
@include('partials.top', ['back' => route('beranda'), 'title' => 'Keranjang'])
<div class="pad">
@if($items->isEmpty())
  <div class="empty"><x-fi ic="bowl"/><p>Keranjangmu masih kosong.</p><a href="{{ route('beranda') }}" class="btn">Cari makanan</a></div>
@else
  @foreach($items->groupBy('kantin_id') as $group)
    <div data-group class="rise" style="--i:{{ $loop->index }}">
      <div class="kn">{{ $group->first()->kantin->nama }}</div>
      @foreach($group as $menu)
        <div class="ci" data-row="{{ $menu->id }}">
          <x-fi :ic="$menu->ikon" :foto="$menu->foto_url" size="s"/>
          <div class="tx"><b>{{ $menu->nama }}</b><div class="mut">{{ rupiah($menu->harga) }} • Ambil {{ jam_label($po['jam']) }}</div></div>
          <div class="r">
            <b data-item-total style="font-size:14px">{{ rupiah($menu->harga * $menu->qty) }}</b>
            @include('partials.qty', ['cart' => [$menu->id => $menu->qty]])
          </div>
        </div>
      @endforeach
    </div>
  @endforeach

  @if(auth()->user()->is_gold)
    <div class="info rise" style="margin-top:12px"><span class="ck"><x-i n="check"/></span><b>Gratis ongkir Member Gold</b></div>
  @endif

  <a href="{{ route('cart.preorder', ['ubah' => 1]) }}" class="tbox rise">
    <span class="mut">Titik kumpul · ketuk untuk ubah</span>
    <b>{{ $po['titik']?->nama ?? 'Pilih titik kumpul' }} • {{ jam_label($po['jam']) }}</b>
    <span class="mut">Jalan kaki/sepeda, ongkir {{ rupiah(config('fouryou.biaya_layanan')) }}</span>
  </a>

  @if($voucher)
    <form method="POST" action="{{ route('cart.voucher.hapus') }}" class="vch" data-noload>
      @csrf @method('DELETE')
      <input value="{{ $voucher }}" readonly aria-label="Voucher dipakai"><button type="submit">Hapus</button>
    </form>
    @if(!$diskon)<div class="mut">Voucher {{ $voucher }} butuh minimal belanja {{ rupiah(config("fouryou.voucher.$voucher.min")) }}.</div>@endif
  @else
    <form method="POST" action="{{ route('cart.voucher') }}" class="vch" data-noload>
      @csrf
      <input name="kode" placeholder="Kode voucher (coba HEMAT5)" aria-label="Kode voucher"><button type="submit">Pakai</button>
    </form>
  @endif

  <div class="sum">
    <div><span>Subtotal</span><span data-sum="subtotal">{{ rupiah($subtotal) }}</span></div>
    <div><span>Layanan (ongkir gratis)</span><span>{{ rupiah($layanan) }}</span></div>
    <div class="{{ $diskon ? '' : 'hide' }}" style="color:var(--gr)"><span>Voucher {{ $voucher }}</span><span data-sum="diskon">−{{ rupiah($diskon) }}</span></div>
    <div class="tot"><span>Total</span><span data-sum="total">{{ rupiah($total) }}</span></div>
  </div>

  <form method="POST" action="{{ route('order.checkout') }}" style="margin-top:16px">
    @csrf
    <button class="btn" type="submit">Pesan Sekarang</button>
  </form>
@endif
</div>
@endsection
