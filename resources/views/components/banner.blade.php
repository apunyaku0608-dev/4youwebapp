@props(['b'])
@php
  $tag = $b->tautan ? 'a' : 'div';
  $bg = $b->gambar_url ? "background-image:url('{$b->gambar_url}')" : "background-image:linear-gradient(120deg,{$b->warna_dari},{$b->warna_ke})";
@endphp
<{{ $tag }} @if($b->tautan) href="{{ $b->tautan }}" @endif {{ $attributes->merge(['class' => 'banner'.($b->gambar_url ? ' img' : '')]) }} style="background-color:{{ $b->warna_dari }};{{ $bg }}">
  <div style="flex:1">
    <h3>{{ $b->judul }}</h3>
    @if($b->subjudul)<p>{{ $b->subjudul }}</p>@endif
    @if($b->label)<span class="pill" style="color:{{ $b->warna_dari }}">{{ $b->label }}</span>@endif
  </div>
  @unless($b->gambar_url)<div class="ring"><span><svg><use href="#f-{{ $b->ikon }}"/></svg></span></div>@endunless
</{{ $tag }}>
