<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('mutasi_stoks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('produk_id')->constrained('produks');
        $table->date('tanggal_operasional');
        $table->timestamp('waktu')->useCurrent();
        $table->enum('tipe', [
            'stok_awal', 'restock', 'penjualan',
            'rusak', 'koreksi_opname', 'waste_tutup'
        ]);
        $table->integer('qty');
        $table->foreignId('karyawan_id')->constrained('karyawans');
        $table->foreignId('shift_id')->nullable()->constrained('shifts');
        $table->foreignId('transaksi_id')->nullable()->constrained('transaksis');
        $table->foreignId('opname_id')->nullable(); // constrained('opnames') ditambah nanti saat tabel opname diisi
        $table->string('keterangan')->nullable();
        $table->timestamps();
    });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_stoks');
    }
};
