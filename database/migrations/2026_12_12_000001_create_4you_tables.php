<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kantins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama');
            $table->string('lokasi')->default('Dalam kampus');
            $table->string('jam_buka', 5)->default('07:00');
            $table->string('jam_tutup', 5)->default('17:00');
            $table->decimal('rating', 2, 1)->default(4.8);
            $table->string('ikon', 20)->default('bowl');
            $table->boolean('is_open')->default(true);
            $table->timestamps();
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kantin_id')->constrained()->cascadeOnDelete();
            $table->string('nama');
            $table->string('deskripsi')->nullable();
            $table->unsignedInteger('harga');
            $table->string('kategori', 20)->default('Makanan'); // Makanan | Minuman | Snack
            $table->string('ikon', 20)->default('bowl');
            $table->string('foto')->nullable();
            $table->boolean('tersedia')->default(true);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('subjudul')->nullable();
            $table->string('label', 40)->nullable();
            $table->string('warna_dari', 7)->default('#E8743B');
            $table->string('warna_ke', 7)->default('#F39A5F');
            $table->string('ikon', 20)->default('burger');
            $table->string('gambar')->nullable();
            $table->string('tautan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('titik_kumpuls', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 12)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kurir_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('titik_kumpul_id')->nullable()->constrained()->nullOnDelete();
            $table->string('jam_ambil', 5);
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('biaya_layanan')->default(2000);
            $table->unsignedInteger('diskon')->default(0);
            $table->unsignedInteger('total');
            $table->string('voucher', 20)->nullable();
            $table->string('metode_bayar', 20)->nullable();
            // menunggu_bayar | dibayar | disiapkan | siap_antar | diantar | tiba | selesai | batal
            $table->string('status', 20)->default('menunggu_bayar')->index();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('diantar_at')->nullable();
            $table->timestamp('tiba_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('kantin_id')->constrained()->cascadeOnDelete();
            $table->string('nama');
            $table->string('ikon', 20)->default('bowl');
            $table->unsignedInteger('harga');
            $table->unsignedInteger('qty');
            $table->string('status', 20)->default('menunggu'); // menunggu | disiapkan | siap
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('titik_kumpuls');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('kantins');
    }
};
