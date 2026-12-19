@php
  $aktifCount = auth()->user()->orders()->whereIn('status', \App\Models\Order::AKTIF)->count();
  $items = [['beranda', 'home', 'Beranda'], ['order.index', 'doc', 'Pesanan'], ['voucher', 'tag', 'Voucher'], ['profil', 'user', 'Profil']];
@endphp
<nav class="bnav" aria-label="Navigasi utama">
  @foreach($items as [$r, $ic, $label])
    <a href="{{ route($r) }}" class="{{ request()->routeIs($r) ? 'on' : '' }}" @if(request()->routeIs($r)) aria-current="page" @endif>
      <x-i :n="$ic"/>{{ $label }}
      @if($r === 'order.index' && $aktifCount)<em>{{ $aktifCount }}</em>@endif
    </a>
  @endforeach
</nav>
