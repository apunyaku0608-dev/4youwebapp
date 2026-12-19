<?php

namespace App\Http\Controllers;

use App\Models\Kantin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function splash()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->homeRoute());
        }

        return view('auth.splash');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return redirect()->intended($user->homeRoute())->with('toast', 'Halo, '.$user->name.'!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['mahasiswa', 'kurir', 'kantin'])],
            'nim' => ['nullable', 'string', 'max:30'],
            'nama_kantin' => ['required_if:role,kantin', 'nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', 'min:6'],
        ], [
            'nama_kantin.required_if' => 'Nama kantin wajib diisi untuk akun kantin.',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'nim' => $data['role'] === 'mahasiswa' ? ($data['nim'] ?? null) : null,
                'role' => $data['role'],
                'status_akun' => in_array($data['role'], User::PERLU_VERIFIKASI, true) ? 'menunggu' : 'aktif',
                'password' => $data['password'],
            ]);
            if ($data['role'] === 'kantin') {
                Kantin::create(['user_id' => $user->id, 'nama' => $data['nama_kantin']]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->homeRoute())->with('toast', $user->isAktif()
            ? 'Akun berhasil dibuat. Selamat datang!'
            : 'Pendaftaran terkirim. Tunggu verifikasi admin, ya.');
    }

    /** Halaman status untuk akun kantin/kurir yang belum diverifikasi. */
    public function statusVerifikasi(Request $request)
    {
        $user = $request->user()->load('kantin');
        if ($user->isAktif()) {
            return redirect($user->homeRoute())->with('toast', 'Akunmu sudah diverifikasi admin. Selamat bergabung!');
        }

        return view('auth.menunggu', compact('user'));
    }

    /** Cek status (JSON) untuk pembaruan otomatis halaman menunggu. */
    public function cekVerifikasi(Request $request)
    {
        return response()->json(['tanda' => $request->user()->status_akun]);
    }

    /** Ajukan ulang setelah ditolak (data boleh diperbaiki). */
    public function ajukanUlang(Request $request)
    {
        $user = $request->user();
        abort_unless($user->status_akun === 'ditolak', 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'nama_kantin' => [$user->role === 'kantin' ? 'required' : 'nullable', 'string', 'max:100'],
        ]);
        $user->update(['name' => $data['name'], 'phone' => $data['phone'] ?? null, 'status_akun' => 'menunggu', 'alasan_tolak' => null]);
        if ($user->role === 'kantin' && $user->kantin) {
            $user->kantin->update(['nama' => $data['nama_kantin']]);
        }

        return back()->with('toast', 'Pengajuan ulang terkirim ke admin.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('toast', 'Kamu sudah keluar.');
    }
}
