@props(['n', 'sm' => false])
<svg {{ $attributes->merge(['class' => 'i'.($sm ? ' sm' : '')]) }} aria-hidden="true"><use href="#i-{{ $n }}"/></svg>
