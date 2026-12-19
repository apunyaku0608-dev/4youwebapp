<?php

namespace App\Http\Controllers\Kantin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Kantin mengajukan banner promosi; admin yang menyetujui dan menayangkannya. */
class BannerController extends Controller
{
    private function kantin(Request $request)
    {
        $kantin = $request->user()->kantin;
        abort_unless($kantin, 404);

        return $kantin;
    }

    public function index(Request $request)
    {
        $kantin = $this->kantin($request);

        return view('kantin.banner.index', [
            'kantin' => $kantin,
            'banners' => $kantin->banners()->latest()->get(),
        ]);
    }

    public function create(Request $request)
    {
        $kantin = $this->kantin($request);

        return view('kantin.banner.form', ['kantin' => $kantin, 'banner' => new Banner([
            'judul' => 'Promo '.$kantin->nama, 'subjudul' => 'Tulis promo singkat, mis. diskon 20% jam istirahat', 'label' => 'Pesan sekarang',
            'warna_dari' => '#E8743B', 'warna_ke' => '#F39A5F', 'ikon' => $kantin->ikon, 'durasi_bulan' => 1,
        ])]);
    }

    public function store(Request $request)
    {
        $kantin = $this->kantin($request);
        if ($kantin->banners()->where('status', 'menunggu')->count() >= 3) {
            return back()->withInput()->with('toast', 'Masih ada 3 pengajuan yang menunggu. Tunggu keputusan admin dulu.');
        }
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:60'],
            'subjudul' => ['nullable', 'string', 'max:120'],
            'label' => ['nullable', 'string', 'max:40'],
            'warna_dari' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'warna_ke' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'ikon' => ['required', Rule::in(array_keys(config('fouryou.ikon')))],
            'gambar' => ['nullable', 'image', 'max:3072'],
            'durasi_bulan' => ['required', 'integer', 'between:1,3'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('banner', 'public');
        }
        $kantin->banners()->create($data + [
            'status' => 'menunggu',
            'aktif' => false,
            'tautan' => route('kantin.show', $kantin, false),
            'urutan' => (int) Banner::max('urutan') + 1,
        ]);

        return redirect()->route('kantin.banner.index')->with('toast', 'Pengajuan banner terkirim ke admin.');
    }

    /** Batalkan pengajuan yang belum diproses / hapus yang ditolak. */
    public function destroy(Request $request, Banner $banner)
    {
        abort_unless($banner->kantin_id === $this->kantin($request)->id && $banner->status !== 'disetujui', 403);
        if ($banner->gambar) {
            Storage::disk('public')->delete($banner->gambar);
        }
        $banner->delete();

        return back()->with('toast', 'Pengajuan banner dihapus.');
    }
}
