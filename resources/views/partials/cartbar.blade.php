@php $count = \App\Support\Cart::count(); $sub = $count ? \App\Support\Cart::subtotal() : 0; @endphp
<a href="{{ route('cart.preorder') }}" class="cbar {{ $count ? '' : 'off' }}" style="--nb: {{ $withNav ?? false ? '66px' : '0px' }}">
  <span class="n" data-bar-count>{{ $count }} item</span>
  <span>Lihat Keranjang</span>
  <span data-bar-sub>{{ rupiah($sub) }}</span>
</a>
