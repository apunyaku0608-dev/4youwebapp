<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'menunggu');
        $q = User::with('kantin')->whereIn('role', User::PERLU_VERIFIKASI);

        return view('admin.verifikasi', [
            'tab' => $tab,
            'users' => (clone $q)->where('status_akun', $tab === 'ditolak' ? 'ditolak' : ($tab === 'aktif' ? 'aktif' : 'menunggu'))
                ->orderBy($tab === 'menunggu' ? 'created_at' : 'updated_at', $tab === 'menunggu' ? 'asc' : 'desc')->get(),
            'jumlah' => (clone $q)->selectRaw('status_akun, COUNT(*) c')->groupBy('status_akun')->pluck('c', 'status_akun'),
        ]);
    }

    private function cek(User $user): void
    {
        abort_unless(in_array($user->role, User::PERLU_VERIFIKASI, true), 404);
    }

    public function terima(User $user)
    {
        $this->cek($user);
        $user->update(['status_akun' => 'aktif', 'alasan_tolak' => null, 'diverifikasi_at' => now()]);

        return back()->with('toast', $user->name.' diverifikasi. Akun '.($user->role === 'kantin' ? 'kantin' : 'kurir').' kini aktif.');
    }

    public function tolak(Request $request, User $user)
    {
        $this->cek($user);
        $data = $request->validate(['alasan' => ['required', 'string', 'max:255']], ['alasan.required' => 'Tulis alasan penolakan agar pendaftar bisa memperbaiki datanya.']);
        $user->update(['status_akun' => 'ditolak', 'alasan_tolak' => $data['alasan'], 'diverifikasi_at' => null]);

        return back()->with('toast', 'Pendaftaran '.$user->name.' ditolak.');
    }
}
