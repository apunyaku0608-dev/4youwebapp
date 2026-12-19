@props(['ic' => 'bowl', 'foto' => null, 'size' => ''])
<span {{ $attributes->merge(['class' => "fi $ic $size"]) }}>@if($foto)<img src="{{ $foto }}" alt="" loading="lazy">@else<svg><use href="#f-{{ $ic }}"/></svg>@endif</span>
