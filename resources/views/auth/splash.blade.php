@extends('layouts.mobile')
@section('title', 'Selamat datang')

@section('screen')
<div class="hero">
  <svg class="ill" viewBox="0 0 240 170" aria-hidden="true">
    <path d="M60 70 120 30 180 70z" fill="#E8743B"/>
    <rect x="72" y="70" width="96" height="62" fill="#fff" stroke="#F1E3D6"/>
    <g fill="#E8743B"><rect x="84" y="80" width="12" height="44" rx="3"/><rect x="104" y="80" width="12" height="44" rx="3"/><rect x="124" y="80" width="12" height="44" rx="3"/><rect x="144" y="80" width="12" height="44" rx="3"/></g>
    <rect x="58" y="132" width="124" height="7" rx="3.5" fill="#1B1F3B"/>
    <circle cx="120" cy="54" r="9" fill="#fff"/><path d="M120 48v6l4 2" stroke="#1B1F3B" stroke-width="2" fill="none" stroke-linecap="round"/>
    <path d="M42 86h28l-4 38H46z" fill="#E8743B"/><path d="M48 86c0-10 16-10 16 0" stroke="#E8743B" stroke-width="3" fill="none"/>
    <path d="M196 20a12 12 0 0 0-12 12c0 9 12 22 12 22s12-13 12-22a12 12 0 0 0-12-12z" fill="#E8743B"/><circle cx="196" cy="32" r="4.5" fill="#fff"/>
  </svg>
  <div class="logo rise" style="--i:1"><span>4</span>you</div>
  <h1 class="rise" style="--i:2">Kantin &amp; UMKM kampus <b>dalam satu aplikasi</b></h1>
  <p class="rise" style="--i:3">Pesan sebelum kelas, ambil di jeda kuliah.</p>
  <div class="dots"><i></i><i></i><i></i></div>
  <a href="{{ route('register') }}" class="btn rise" style="--i:4">Mulai Sekarang</a>
  <a href="{{ route('login') }}" class="masuk rise" style="--i:5;display:grid;place-items:center">Masuk</a>
</div>
@endsection
