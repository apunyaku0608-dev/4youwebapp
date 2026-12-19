<?php

return [
    // Biaya layanan flat per pesanan (berapa pun jumlah kantinnya). Jadi pendapatan kurir.
    'biaya_layanan' => 2000,

    // Harga sewa banner promosi per mitra per bulan.
    'harga_banner' => 50000,

    // Komisi aplikasi dari penjualan kantin/UMKM.
    'komisi' => 0.10,

    // Batas waktu pembayaran (menit).
    'batas_bayar' => 15,

    // Pilihan jam ambil (jeda kuliah).
    'jam_ambil' => [
        '10:00' => 'Jeda kelas 1',
        '12:00' => 'Istirahat',
        '14:30' => 'Jeda kelas 3',
    ],

    'metode_bayar' => [
        'QRIS' => '#E8743B',
        'GoPay' => '#3D7FE0',
        'OVO' => '#6E3FC9',
        'DANA' => '#2F8FE8',
        'ShopeePay' => '#EE5A24',
    ],

    'kategori' => ['Makanan', 'Minuman', 'Snack'],

    'ikon' => ['bowl' => 'Makanan berkuah/nasi', 'burger' => 'Roti/gorengan', 'cup' => 'Minuman', 'snack' => 'Jajanan', 'promo' => 'Promo'],

    // Voucher demo. min = minimal belanja, potongan = nominal, atau persen + maks.
    'voucher' => [
        'HEMAT5' => ['nama' => 'Potongan Rp5.000', 'min' => 25000, 'potongan' => 5000],
        'UMKM10' => ['nama' => 'Diskon 10% (maks Rp8.000)', 'min' => 15000, 'persen' => 10, 'maks' => 8000],
    ],
];
