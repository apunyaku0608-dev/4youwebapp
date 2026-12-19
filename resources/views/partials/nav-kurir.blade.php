@php $items = [['kurir.dashboard', 'bike', 'Tugas'], ['kurir.riwayat', 'doc', 'Riwayat'], ['profil', 'user', 'Profil']]; @endphp
<nav class="bnav" aria-label="Navigasi kurir">
  @foreach($items as [$r, $ic, $label])
    <a href="{{ route($r) }}" class="{{ request()->routeIs($r) ? 'on' : '' }}"><x-i :n="$ic"/>{{ $label }}</a>
  @endforeach
</nav>
