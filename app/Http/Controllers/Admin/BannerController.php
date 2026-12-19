<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BannerController extends Controller
{
    private function aturan(): array
    {
        return [
            'judul' => ['required', 'string', 'max:60'],
            'subjudul' => ['nullable', 'string', 'max:120'],
            'label' => ['nullable', 'string', 'max:40'],
            'warna_dari' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'warna_ke' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'ikon' => ['required', Rule::in(array_keys(config('fouryou.ikon')))],
            'gambar' => ['nullable', 'image', 'max:3072'],
            'tautan' => ['nullable', 'string', 'max:255'],
            'aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function index()
    {
        return view('admin.banner.index', [
            'permintaan' => Banner::with('kantin')->where('status', 'menunggu')->oldest()->get(),
            'banners' => Banner::with('kantin')->where('status', 'disetujui')->orderBy('urutan')->orderBy('id')->get(),
            'ditolak' => Banner::with('kantin')->where('status', 'ditolak')->latest()->limit(10)->get(),
        ]);
    }

    public function create()
    {
        return view('admin.banner.form', ['banner' => new Banner([
            'judul' => 'Promo Baru', 'subjudul' => 'Tulis keterangan singkat', 'label' => 'Lihat',
            'warna_dari' => '#E8743B', 'warna_ke' => '#F39A5F', 'ikon' => 'burger', 'aktif' => true,
            'urutan' => (int) Banner::max('urutan') + 1,
        ])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $data['aktif'] = $request->boolean('aktif');
        $data['urutan'] = $data['urutan'] ?? ((int) Banner::max('urutan') + 1);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('banner', 'public');
        }
        Banner::create($data + ['status' => 'disetujui']);

        return redirect()->route('admin.banner.index')->with('toast', 'Banner ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banner.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate($this->aturan());
        $data['aktif'] = $request->boolean('aktif');
        $data['urutan'] = $data['urutan'] ?? $banner->urutan;
        if ($request->hasFile('gambar')) {
            if ($banner->gambar) {
                Storage::disk('public')->delete($banner->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('banner', 'public');
        } elseif ($request->boolean('hapus_gambar') && $banner->gambar) {
            Storage::disk('public')->delete($banner->gambar);
            $data['gambar'] = null;
        } else {
            unset($data['gambar']);
        }
        $banner->update($data);

        return redirect()->route('admin.banner.index')->with('toast', 'Banner diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->gambar) {
            Storage::disk('public')->delete($banner->gambar);
        }
        $banner->delete();

        return back()->with('toast', 'Banner dihapus.');
    }

    /** Setujui permintaan banner dari kantin: langsung tayang selama durasi yang diajukan. */
    public function setujui(Banner $banner)
    {
        abort_unless($banner->status === 'menunggu', 422);
        $banner->update([
            'status' => 'disetujui', 'aktif' => true, 'alasan_tolak' => null,
            'berakhir_at' => now()->addMonths(max(1, $banner->durasi_bulan)),
            'urutan' => (int) Banner::where('status', 'disetujui')->max('urutan') + 1,
        ]);

        return back()->with('toast', 'Banner "'.$banner->judul.'" disetujui dan tayang di beranda.');
    }

    public function tolak(Request $request, Banner $banner)
    {
        abort_unless($banner->status === 'menunggu', 422);
        $data = $request->validate(['alasan' => ['required', 'string', 'max:255']], ['alasan.required' => 'Tulis alasan penolakan untuk kantin.']);
        $banner->update(['status' => 'ditolak', 'aktif' => false, 'alasan_tolak' => $data['alasan']]);

        return back()->with('toast', 'Permintaan banner ditolak.');
    }

    public function toggle(Request $request, Banner $banner)
    {
        $banner->update(['aktif' => ! $banner->aktif]);

        if ($request->expectsJson()) {
            return response()->json(['aktif' => $banner->aktif]);
        }

        return back()->with('toast', $banner->aktif ? 'Banner ditampilkan.' : 'Banner disembunyikan.');
    }

    /** Simpan urutan hasil drag & drop: ids[] berurutan. */
    public function urutan(Request $request)
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach ($ids as $i => $id) {
            Banner::whereKey($id)->update(['urutan' => $i + 1]);
        }

        return response()->json(['ok' => true]);
    }
}
