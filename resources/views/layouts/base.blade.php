<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#E8743B">
<title>@yield('title', 'Pesan dari Kantin Kampus') · 4you</title>
<link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/4you.css') }}?v=1">
@stack('head')
</head>
<body @auth @if(auth()->user()->role === 'mahasiswa') data-cart-url="{{ route('cart.item') }}" @endif @endauth>
@include('partials.sprite')
<div class="toast-wrap" role="status" aria-live="polite">
  @if(session('toast'))<span class="hide" data-toast="{{ session('toast') }}"></span>@endif
  @if($errors->any())<span class="hide" data-toast="{{ $errors->first() }}"></span>@endif
</div>

@yield('body')

<div class="sheet" id="confirm-sheet" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
  <div class="in">
    <div class="grab"></div>
    <h3 id="confirm-title" style="margin-bottom:6px">Yakin?</h3>
    <p class="mut" style="font-size:14px" data-confirm-text></p>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px">
      <button type="button" class="btn ol" data-close>Batal</button>
      <button type="button" class="btn" data-confirm-yes>Ya, lanjut</button>
    </div>
  </div>
</div>

<script src="{{ asset('js/4you.js') }}?v=1" defer></script>
@stack('scripts')
</body>
</html>
