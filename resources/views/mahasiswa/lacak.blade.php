@extends('layouts.mobile')
@section('title', 'Lacak Pesanan')

@section('screen')
@include('partials.top', ['back' => route('order.index'), 'title' => 'Lacak Pesanan'])
<div class="pad" data-lacak="{{ route('order.status', $order) }}" data-status="{{ $order->status }}" data-step="{{ $order->step }}">
  <div class="map rise">
    <svg viewBox="0 0 240 150" role="img" aria-label="Peta posisi kurir menuju titik kumpul">
      <g fill="#D6E3D0"><rect x="8" y="8" width="104" height="44" rx="6"/><rect x="142" y="8" width="90" height="44" rx="6"/><rect x="8" y="76" width="30" height="66" rx="6"/><rect x="62" y="76" width="54" height="66" rx="6"/><rect x="142" y="76" width="90" height="66" rx="6"/></g>
      <path class="route" d="M50 118V64h78V30" fill="none" stroke="#E8743B" stroke-width="4" stroke-linejoin="round" stroke-linecap="round"/>
      <rect x="146" y="16" width="86" height="20" rx="10" fill="#fff"/>
      <text x="189" y="30" font-size="9.5" font-weight="600" text-anchor="middle" fill="#1B1F3B" font-family="Poppins,sans-serif">{{ \Illuminate\Support\Str::limit($order->titik?->nama ?? 'Titik kumpul', 17, '…') }}</text>
      <g transform="translate(128 30)"><circle class="pulse" r="7" fill="#E8743B" opacity=".4"/><path d="M0 0c0 0-9-8-9-15a9 9 0 0 1 18 0c0 7-9 15-9 15z" fill="#E8743B"/><circle cy="-15" r="3.5" fill="#fff"/></g>
      <g id="kdot" transform="translate(50 118)"><circle r="10" fill="#fff"/><circle r="6.5" fill="#3D7FE0"/></g>
      <g transform="translate(50 118)" opacity=".9"><rect x="-26" y="10" width="52" height="14" rx="7" fill="#1B1F3B"/><text y="20" font-size="7.5" text-anchor="middle" fill="#fff" font-family="Poppins,sans-serif">Kantin</text></g>
    </svg>
  </div>

  <div class="kur card rise {{ $order->kurir ? '' : 'hide' }}" style="--i:1" data-kurir>
    <span class="av" data-kurir-av>{{ $order->kurir?->inisial }}</span>
    <div class="tx"><b data-kurir-nama>{{ $order->kurir?->name }}</b><div class="mut">Kurir 4you • <span class="star">★</span> 4,9</div></div>
    <button type="button" class="ib" data-sheet="kurir-sheet" aria-label="Hubungi kurir"><x-i n="phone"/></button>
  </div>

  <div class="eta" data-eta aria-live="polite">{{ $order->status_label }}</div>
  <div class="steps" aria-hidden="true"><i></i><s></s><i></i><s></s><i></i></div>
  <div class="stl"><span>Disiapkan</span><span>Diantar</span><span>Tiba</span></div>

  <div class="ringkas card rise" style="--i:2">
    <div><span class="mut">Kode pesanan</span><b>{{ $order->kode }}</b></div>
    <div><span class="mut">Titik kumpul</span><span>{{ $order->titik?->nama }} • {{ jam_label($order->jam_ambil) }}</span></div>
    <div style="border-top:1px dashed var(--line);padding-top:6px;margin-top:6px"><span class="mut">{{ $order->items->sum('qty') }} item · {{ $order->metode_bayar }}</span><b class="price">{{ rupiah($order->total) }}</b></div>
  </div>

  <a href="{{ route('order.siap', $order) }}" class="btn hide" data-siap-btn style="margin-bottom:10px">Lihat kode ambil</a>
  <button type="button" class="btn bl" data-sheet="kurir-sheet">Hubungi Kurir</button>
  <form method="POST" action="{{ route('order.batal', $order) }}" data-batal-form data-confirm="Batalkan pesanan {{ $order->kode }}? Dana akan dikembalikan (demo)." class="{{ $order->status === 'dibayar' ? '' : 'hide' }}">
    @csrf
    <button class="btn ghost" type="submit" style="color:var(--mut);margin-top:6px">Batalkan pesanan</button>
  </form>
  <p class="note">Status diperbarui otomatis setiap beberapa detik.</p>
</div>
@endsection

@push('sheets')
<div class="sheet" id="kurir-sheet" role="dialog" aria-modal="true">
  <div class="in">
    <div class="grab"></div>
    <div class="sh"><h3>Hubungi kurir</h3><button type="button" class="ib" data-close aria-label="Tutup"><x-i n="x"/></button></div>
    <p class="mut" style="font-size:14px">Nomor kurir: <b style="color:var(--nv)" data-kurir-phone>{{ $order->kurir?->phone ?? 'belum ada kurir' }}</b></p>
    <div style="display:grid;gap:10px">
      @foreach(['Saya sudah di titik kumpul', 'Tolong tunggu sebentar ya', 'Titip di meja petugas saja'] as $m)
        <button type="button" class="btn ol" data-close onclick="toast('Pesan terkirim ke kurir (demo)')">{{ $m }}</button>
      @endforeach
    </div>
  </div>
</div>
@endpush
