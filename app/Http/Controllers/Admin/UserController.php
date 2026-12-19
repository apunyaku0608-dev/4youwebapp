<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');
        $q = trim((string) $request->query('q'));
        $users = User::with('kantin')
            ->when($role, fn ($u) => $u->where('role', $role))
            ->when($q !== '', fn ($u) => $u->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")))
            ->orderBy('role')->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.user.index', ['users' => $users, 'role' => $role, 'q' => $q, 'jumlah' => User::selectRaw('role, COUNT(*) c')->groupBy('role')->pluck('c', 'role')]);
    }

    public function create()
    {
        return view('admin.user.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'nama_kantin' => ['required_if:role,kantin', 'nullable', 'string', 'max:100'],
            'password' => ['required', 'min:6'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create($data + ['status_akun' => 'aktif', 'diverifikasi_at' => now()]);
            if ($data['role'] === 'kantin') {
                Kantin::create(['user_id' => $user->id, 'nama' => $data['nama_kantin']]);
            }
        });

        return redirect()->route('admin.user.index')->with('toast', 'Akun '.$data['name'].' dibuat.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('toast', 'Tidak bisa menghapus akunmu sendiri.');
        }
        $user->delete();

        return back()->with('toast', 'Akun dihapus.');
    }
}
