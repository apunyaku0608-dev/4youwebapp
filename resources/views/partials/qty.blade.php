@php $q = $cart[$menu->id] ?? 0; @endphp
<div data-qty="{{ $menu->id }}">
  @if(!$menu->tersedia)
    <span class="badge n">Habis</span>
  @elseif($q)
    <div class="qty"><button type="button" class="qb" data-cart="{{ $menu->id }}" data-delta="-1" aria-label="Kurangi">−</button><b>{{ $q }}</b><button type="button" class="qb f" data-cart="{{ $menu->id }}" data-delta="1" aria-label="Tambah">+</button></div>
  @else
    <button type="button" class="qb" data-cart="{{ $menu->id }}" data-delta="1" aria-label="Tambah {{ $menu->nama }} ke keranjang">+</button>
  @endif
</div>
