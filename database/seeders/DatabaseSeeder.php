<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Kantin;
use App\Models\TitikKumpul;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = 'password';

        User::create(['name' => 'Admin 4you', 'email' => 'admin@4you.test', 'password' => $pw, 'role' => 'admin']);
        User::create(['name' => 'Rizky Mahasiswa', 'email' => 'mahasiswa@4you.test', 'password' => $pw, 'role' => 'mahasiswa', 'nim' => '221011400123', 'phone' => '081234500001']);
        User::create(['name' => 'Budi Santoso', 'email' => 'kurir@4you.test', 'password' => $pw, 'role' => 'kurir', 'phone' => '081234567890']);

        foreach (['Lantai 1 depan lift' => 'Tersedia di tiap fakultas', 'Taman Kampus' => 'Titik kumpul tetap', 'Gerbang Utama' => 'Untuk pesanan dari luar'] as $nama => $ket) {
            TitikKumpul::create(['nama' => $nama, 'keterangan' => $ket]);
        }

        $kantins = [
            ['Kantin Gedung A', 'kantin@4you.test', 'Dalam kampus', '07:00', '17:00', 4.8, 'burger', [
                ['Nasi Geprek', 'Ayam geprek, sambal, nasi', 15000, 'Makanan', 'bowl'],
                ['Ayam Penyet', 'Lalapan & sambal terasi', 18000, 'Makanan', 'bowl'],
                ['Mie Goreng', 'Telur & sayur', 13000, 'Makanan', 'bowl'],
                ['Es Kopi Susu', 'Gula aren', 12000, 'Minuman', 'cup'],
                ['Es Jeruk', 'Jeruk peras segar', 7000, 'Minuman', 'cup'],
                ['Pisang Goreng', 'Isi 3, taburan gula', 8000, 'Snack', 'snack'],
            ]],
            ['Warung Jajan Taman', 'jajan@4you.test', 'Dalam kampus', '08:00', '16:00', 4.7, 'snack', [
                ['Es Teh', 'Manis, es batu', 5000, 'Minuman', 'cup'],
                ['Risoles', 'Ragout ayam sayur', 5000, 'Snack', 'burger'],
                ['Cireng Rujak', 'Isi 5, bumbu rujak', 8000, 'Snack', 'snack'],
                ['Roti Bakar', 'Cokelat keju', 12000, 'Snack', 'burger'],
                ['Thai Tea', 'Ukuran besar', 10000, 'Minuman', 'cup'],
            ]],
            ['Warung Geprek Juara', 'geprek@4you.test', 'Sekitar kampus', '09:00', '20:00', 4.9, 'bowl', [
                ['Geprek Keju', 'Ayam geprek, keju mozarela', 20000, 'Makanan', 'bowl'],
                ['Geprek Original', 'Sambal level 1-5', 14000, 'Makanan', 'bowl'],
                ['Nasi Telur Balado', 'Telur, nasi, lalapan', 11000, 'Makanan', 'bowl'],
                ['Es Teh Jumbo', 'Gelas 1 liter', 6000, 'Minuman', 'cup'],
            ]],
        ];

        foreach ($kantins as [$nama, $email, $lokasi, $buka, $tutup, $rating, $ikon, $menus]) {
            $owner = User::create(['name' => 'Pemilik '.$nama, 'email' => $email, 'password' => $pw, 'role' => 'kantin', 'phone' => '0812'.random_int(10000000, 99999999)]);
            $kantin = Kantin::create(['user_id' => $owner->id, 'nama' => $nama, 'lokasi' => $lokasi, 'jam_buka' => $buka, 'jam_tutup' => $tutup, 'rating' => $rating, 'ikon' => $ikon]);
            foreach ($menus as [$n, $d, $h, $k, $i]) {
                $kantin->menus()->create(['nama' => $n, 'deskripsi' => $d, 'harga' => $h, 'kategori' => $k, 'ikon' => $i]);
            }
        }

        // Contoh pendaftar yang menunggu verifikasi admin
        User::create(['name' => 'Sari Kurniawati', 'email' => 'kurir.baru@4you.test', 'password' => $pw, 'role' => 'kurir', 'status_akun' => 'menunggu', 'phone' => '081298765432']);
        $calon = User::create(['name' => 'Rina Marlina', 'email' => 'kantin.baru@4you.test', 'password' => $pw, 'role' => 'kantin', 'status_akun' => 'menunggu', 'phone' => '081377788899']);
        $kedai = Kantin::create(['user_id' => $calon->id, 'nama' => 'Kedai Kopi Rina', 'lokasi' => 'Sekitar kampus', 'ikon' => 'cup']);
        $kedai->menus()->create(['nama' => 'Kopi Susu Aren', 'deskripsi' => 'Es kopi susu gula aren', 'harga' => 13000, 'kategori' => 'Minuman', 'ikon' => 'cup']);
        $kedai->menus()->create(['nama' => 'Roti Bakar Srikaya', 'deskripsi' => 'Selai srikaya', 'harga' => 10000, 'kategori' => 'Snack', 'ikon' => 'burger']);

        Banner::create(['judul' => 'Gratis Ongkir', 'subjudul' => 'Member Gold, dalam kampus', 'label' => 'Daftar', 'warna_dari' => '#E8743B', 'warna_ke' => '#F39A5F', 'ikon' => 'burger', 'urutan' => 1]);
        Banner::create(['judul' => 'Diskon UMKM 10%', 'subjudul' => 'Pakai kode UMKM10 di keranjang', 'label' => 'Pakai kode', 'warna_dari' => '#2FA65A', 'warna_ke' => '#6CCB8C', 'ikon' => 'snack', 'urutan' => 2]);
        Banner::create(['judul' => 'Pre-Order Jam Kuliah', 'subjudul' => 'Pesan sebelum kelas, ambil saat jeda', 'label' => 'Coba sekarang', 'warna_dari' => '#1B1F3B', 'warna_ke' => '#3D4A8A', 'ikon' => 'cup', 'urutan' => 3]);

        // Contoh permintaan banner dari kantin yang menunggu persetujuan admin
        $geprek = Kantin::where('nama', 'Warung Geprek Juara')->first();
        Banner::create(['kantin_id' => $geprek->id, 'judul' => 'Geprek Juara Diskon 20%', 'subjudul' => 'Khusus pesanan jam 12.00', 'label' => 'Pesan sekarang', 'warna_dari' => '#E5484D', 'warna_ke' => '#FF8A8E', 'ikon' => 'bowl', 'aktif' => false, 'status' => 'menunggu', 'durasi_bulan' => 1, 'catatan' => 'Promo selama minggu UAS', 'tautan' => '/kantin/'.$geprek->id, 'urutan' => 4]);
    }
}
