<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah tipe 'penjualan_online' ke ENUM tipe
        DB::statement("ALTER TABLE mutasi_stoks MODIFY COLUMN tipe ENUM(
            'stok_awal', 'restock', 'penjualan', 'rusak',
            'koreksi_opname', 'waste_tutup', 'pembatalan', 'penjualan_online'
        ) NOT NULL");

        // 2. Jadikan karyawan_id NULLABLE (agar transaksi online QRIS bisa mencatat mutasi otomatis sebelum disentuh staf)
        DB::statement("ALTER TABLE mutasi_stoks MODIFY COLUMN karyawan_id BIGINT UNSIGNED NULL");

        // 3. Tambah kolom relasi pesanan_online_id (nullable)
        Schema::table('mutasi_stoks', function (Blueprint $table) {
            $table->foreignId('pesanan_online_id')
                ->nullable()
                ->after('transaksi_id')
                ->constrained('pesanan_onlines')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('mutasi_stoks', function (Blueprint $table) {
            $table->dropForeign(['pesanan_online_id']);
            $table->dropColumn('pesanan_online_id');
        });

        DB::statement("ALTER TABLE mutasi_stoks MODIFY COLUMN karyawan_id BIGINT UNSIGNED NOT NULL");

        DB::statement("ALTER TABLE mutasi_stoks MODIFY COLUMN tipe ENUM(
            'stok_awal', 'restock', 'penjualan', 'rusak',
            'koreksi_opname', 'waste_tutup', 'pembatalan'
        ) NOT NULL");
    }
};