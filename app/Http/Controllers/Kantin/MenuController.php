<?php

namespace App\Http\Controllers\Kantin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    private function punya(Request $request, Menu $menu): void
    {
        abort_unless($request->user()->kantin && $menu->kantin_id === $request->user()->kantin->id, 403);
    }

    private function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:500', 'max:1000000'],
            'kategori' => ['required', Rule::in(config('fouryou.kategori'))],
            'ikon' => ['required', Rule::in(array_keys(config('fouryou.ikon')))],
            'foto' => ['nullable', 'image', 'max:2048'],
            'tersedia' => ['nullable', 'boolean'],
        ];
    }

    public function index(Request $request)
    {
        $kantin = $request->user()->kantin;
        abort_unless($kantin, 404);

        return view('kantin.menu.index', ['kantin' => $kantin, 'menus' => $kantin->menus()->orderBy('kategori')->orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('kantin.menu.form', ['menu' => new Menu(['kategori' => 'Makanan', 'ikon' => 'bowl', 'tersedia' => true])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $data['tersedia'] = $request->boolean('tersedia');
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('menu', 'public');
        }
        $request->user()->kantin->menus()->create($data);

        return redirect()->route('kantin.menu.index')->with('toast', 'Menu "'.$data['nama'].'" ditambahkan.');
    }

    public function edit(Request $request, Menu $menu)
    {
        $this->punya($request, $menu);

        return view('kantin.menu.form', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $this->punya($request, $menu);
        $data = $request->validate($this->aturan());
        $data['tersedia'] = $request->boolean('tersedia');
        if ($request->hasFile('foto')) {
            if ($menu->foto) {
                Storage::disk('public')->delete($menu->foto);
            }
            $data['foto'] = $request->file('foto')->store('menu', 'public');
        } elseif ($request->boolean('hapus_foto') && $menu->foto) {
            Storage::disk('public')->delete($menu->foto);
            $data['foto'] = null;
        } else {
            unset($data['foto']);
        }
        $menu->update($data);

        return redirect()->route('kantin.menu.index')->with('toast', 'Menu diperbarui.');
    }

    public function destroy(Request $request, Menu $menu)
    {
        $this->punya($request, $menu);
        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }
        $menu->delete();

        return back()->with('toast', 'Menu dihapus.');
    }

    public function toggle(Request $request, Menu $menu)
    {
        $this->punya($request, $menu);
        $menu->update(['tersedia' => ! $menu->tersedia]);

        if ($request->expectsJson()) {
            return response()->json(['tersedia' => $menu->tersedia]);
        }

        return back()->with('toast', $menu->nama.($menu->tersedia ? ' tersedia lagi.' : ' ditandai habis.'));
    }
}
