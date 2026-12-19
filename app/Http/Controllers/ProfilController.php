<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $stat = $user->role === 'kurir'
            ? ['label' => 'Antaran selesai', 'jumlah' => $user->antaran()->where('status', 'selesai')->count(), 'uang' => $user->antaran()->where('status', 'selesai')->sum('biaya_layanan')]
            : ['label' => 'Pesanan selesai', 'jumlah' => $user->orders()->where('status', 'selesai')->count(), 'uang' => $user->orders()->where('status', 'selesai')->sum('total')];

        return view('profil', compact('user', 'stat'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'nim' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'confirmed', 'min:6'],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return back()->with('toast', 'Profil disimpan.');
    }
}
