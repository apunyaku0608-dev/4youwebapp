<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // aktif | menunggu | ditolak  (akun kantin & kurir baru wajib diverifikasi admin)
            $table->string('status_akun', 20)->default('aktif')->after('role')->index();
            $table->string('alasan_tolak')->nullable()->after('status_akun');
            $table->timestamp('diverifikasi_at')->nullable()->after('alasan_tolak');
        });

        Schema::table('banners', function (Blueprint $table) {
            // banner yang diajukan kantin; null = dibuat admin
            $table->foreignId('kantin_id')->nullable()->after('id')->constrained()->nullOnDelete();
            // disetujui | menunggu | ditolak
            $table->string('status', 20)->default('disetujui')->after('aktif')->index();
            $table->unsignedTinyInteger('durasi_bulan')->default(1)->after('status');
            $table->string('catatan')->nullable()->after('durasi_bulan');      // pesan dari kantin
            $table->string('alasan_tolak')->nullable()->after('catatan');      // alasan dari admin
            $table->timestamp('berakhir_at')->nullable()->after('alasan_tolak');
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kantin_id');
            $table->dropColumn(['status', 'durasi_bulan', 'catatan', 'alasan_tolak', 'berakhir_at']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status_akun', 'alasan_tolak', 'diverifikasi_at']);
        });
    }
};
