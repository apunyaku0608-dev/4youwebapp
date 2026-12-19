@extends('layouts.panel')
@section('title', 'Pengguna')
@section('heading', 'Pengguna')
@section('sub', $users->total().' akun terdaftar')
@section('actions')<a href="{{ route('admin.user.create') }}" class="btn sm"><x-i n="plus" sm/> Tambah akun</a>@endsection

@section('content')
<div class="toolbar">
  <form method="GET" class="srch" data-noload>
    <x-i n="search"/><input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email" aria-label="Cari pengguna">
    @if($role)<input type="hidden" name="role" value="{{ $role }}">@endif
  </form>
  <div class="fchips">
    <a href="{{ route('admin.user.index', array_filter(['q' => $q])) }}" class="{{ $role ? '' : 'on' }}">Semua</a>
    @foreach(\App\Models\User::ROLES as $r => $label)
      <a href="{{ route('admin.user.index', array_filter(['role' => $r, 'q' => $q])) }}" class="{{ $role === $r ? 'on' : '' }}">{{ $label }} <span class="mut">{{ $jumlah[$r] ?? 0 }}</span></a>
    @endforeach
  </div>
</div>
<div class="box card rise">
  <div class="tblw">
    <table class="tbl">
      <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>No. HP</th><th>Bergabung</th><th></th></tr></thead>
      <tbody>
        @forelse($users as $u)
          <tr>
            <td><div style="display:flex;align-items:center;gap:10px"><span class="fi s" style="font-weight:700;color:var(--or);font-size:13px">{{ $u->inisial }}</span><div><b style="display:block">{{ $u->name }}</b>@if($u->kantin)<span class="mut">{{ $u->kantin->nama }}</span>@endif</div></div></td>
            <td class="mut">{{ $u->email }}</td>
            <td><span class="badge {{ ['admin' => 'n', 'kurir' => 'b', 'kantin' => 'g'][$u->role] ?? '' }}">{{ \App\Models\User::ROLES[$u->role] ?? $u->role }}</span>@if($u->status_akun !== 'aktif') <span class="badge {{ $u->status_akun === 'ditolak' ? 'r' : 'y' }}">{{ $u->status_akun === 'ditolak' ? 'Ditolak' : 'Menunggu' }}</span>@endif</td>
            <td class="mut">{{ $u->phone ?: '—' }}</td>
            <td class="mut">{{ $u->created_at->translatedFormat('d M Y') }}</td>
            <td><div class="rowact">@if($u->id !== auth()->id())<form method="POST" action="{{ route('admin.user.destroy', $u) }}" data-confirm="Hapus akun {{ $u->name }}? Data terkait ikut terhapus.">@csrf @method('DELETE')<button class="ibtn del" type="submit" aria-label="Hapus"><x-i n="trash" sm/></button></form>@endif</div></td>
          </tr>
        @empty
          <tr><td colspan="6" class="mut" style="text-align:center;padding:30px">Tidak ada pengguna yang cocok.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($users->hasPages())
    <div class="pagin">
      @if($users->previousPageUrl())<a href="{{ $users->previousPageUrl() }}">‹ Sebelumnya</a>@endif
      <span class="on">{{ $users->currentPage() }} / {{ $users->lastPage() }}</span>
      @if($users->nextPageUrl())<a href="{{ $users->nextPageUrl() }}">Berikutnya ›</a>@endif
    </div>
  @endif
</div>
@endsection
