<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Kantin;
use App\Http\Controllers\Kurir;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// ---------- Tamu ----------
Route::get('/', [AuthController::class, 'splash'])->name('splash');
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/home', fn () => redirect(auth()->user()->homeRoute()))->name('home');
    Route::get('/verifikasi', [AuthController::class, 'statusVerifikasi'])->name('verifikasi.status');
    Route::get('/verifikasi/cek', [AuthController::class, 'cekVerifikasi'])->name('verifikasi.cek');
    Route::post('/verifikasi/ajukan-ulang', [AuthController::class, 'ajukanUlang'])->name('verifikasi.ulang');

    // ---------- Mahasiswa ----------
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/beranda', [Mahasiswa\HomeController::class, 'beranda'])->name('beranda');
        Route::get('/kantin/{kantin}', [Mahasiswa\HomeController::class, 'kantin'])->name('kantin.show');
        Route::get('/voucher', [Mahasiswa\HomeController::class, 'voucher'])->name('voucher');

        Route::post('/keranjang/item', [Mahasiswa\CartController::class, 'item'])->name('cart.item');
        Route::get('/keranjang', [Mahasiswa\CartController::class, 'index'])->name('cart.index');
        Route::get('/pre-order', [Mahasiswa\CartController::class, 'preorder'])->name('cart.preorder');
        Route::post('/pre-order', [Mahasiswa\CartController::class, 'savePreorder']);
        Route::post('/keranjang/voucher', [Mahasiswa\CartController::class, 'voucher'])->name('cart.voucher');
        Route::delete('/keranjang/voucher', [Mahasiswa\CartController::class, 'hapusVoucher'])->name('cart.voucher.hapus');

        Route::post('/checkout', [Mahasiswa\OrderController::class, 'checkout'])->name('order.checkout');
        Route::get('/pesanan', [Mahasiswa\OrderController::class, 'index'])->name('order.index');
        Route::get('/pesanan/{order}/bayar', [Mahasiswa\OrderController::class, 'bayar'])->name('order.bayar');
        Route::post('/pesanan/{order}/bayar', [Mahasiswa\OrderController::class, 'prosesBayar']);
        Route::get('/pesanan/{order}/lacak', [Mahasiswa\OrderController::class, 'lacak'])->name('order.lacak');
        Route::get('/pesanan/{order}/status', [Mahasiswa\OrderController::class, 'status'])->name('order.status');
        Route::get('/pesanan/{order}/siap', [Mahasiswa\OrderController::class, 'siap'])->name('order.siap');
        Route::post('/pesanan/{order}/batal', [Mahasiswa\OrderController::class, 'batal'])->name('order.batal');
    });

    Route::middleware('role:mahasiswa,kurir')->group(function () {
        Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
        Route::put('/profil', [ProfilController::class, 'update']);
    });

    // ---------- Kurir ----------
    Route::middleware('role:kurir')->prefix('kurir')->name('kurir.')->group(function () {
        Route::get('/', [Kurir\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/riwayat', [Kurir\DashboardController::class, 'riwayat'])->name('riwayat');
        Route::get('/cek', [Kurir\DashboardController::class, 'cek'])->name('cek');
        Route::post('/order/{order}/ambil', [Kurir\DashboardController::class, 'ambil'])->name('ambil');
        Route::post('/order/{order}/tiba', [Kurir\DashboardController::class, 'tiba'])->name('tiba');
        Route::post('/order/{order}/selesai', [Kurir\DashboardController::class, 'selesai'])->name('selesai');
    });

    // ---------- Kantin / UMKM ----------
    Route::middleware('role:kantin')->prefix('kantin-panel')->name('kantin.')->group(function () {
        Route::get('/', [Kantin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/cek', [Kantin\DashboardController::class, 'cek'])->name('cek');
        Route::post('/buka-tutup', [Kantin\DashboardController::class, 'toggle'])->name('toggle');
        Route::post('/order/{order}/terima', [Kantin\DashboardController::class, 'terima'])->name('terima');
        Route::post('/order/{order}/siap', [Kantin\DashboardController::class, 'siap'])->name('siap');
        Route::get('/laporan', [Kantin\DashboardController::class, 'laporan'])->name('laporan');
        Route::post('/menu/{menu}/toggle', [Kantin\MenuController::class, 'toggle'])->name('menu.toggle');
        Route::resource('menu', Kantin\MenuController::class)->except('show');
        Route::get('/banner', [Kantin\BannerController::class, 'index'])->name('banner.index');
        Route::get('/banner/ajukan', [Kantin\BannerController::class, 'create'])->name('banner.create');
        Route::post('/banner', [Kantin\BannerController::class, 'store'])->name('banner.store');
        Route::delete('/banner/{banner}', [Kantin\BannerController::class, 'destroy'])->name('banner.destroy');
        Route::get('/profil', [Kantin\DashboardController::class, 'profil'])->name('profil');
        Route::put('/profil', [Kantin\DashboardController::class, 'updateProfil']);
    });

    // ---------- Admin ----------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/verifikasi', [Admin\VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::post('/verifikasi/{user}/terima', [Admin\VerifikasiController::class, 'terima'])->name('verifikasi.terima');
        Route::post('/verifikasi/{user}/tolak', [Admin\VerifikasiController::class, 'tolak'])->name('verifikasi.tolak');
        Route::post('/banner/{banner}/toggle', [Admin\BannerController::class, 'toggle'])->name('banner.toggle');
        Route::post('/banner/{banner}/setujui', [Admin\BannerController::class, 'setujui'])->name('banner.setujui');
        Route::post('/banner/{banner}/tolak', [Admin\BannerController::class, 'tolak'])->name('banner.tolak');
        Route::post('/banner/urutan', [Admin\BannerController::class, 'urutan'])->name('banner.urutan');
        Route::resource('banner', Admin\BannerController::class)->except('show');
        Route::resource('user', Admin\UserController::class)->only(['index', 'create', 'store', 'destroy']);
    });
});
