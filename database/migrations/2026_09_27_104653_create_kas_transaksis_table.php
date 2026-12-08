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
    Schema::create('kas_transaksis', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->enum('tipe', ['masuk', 'keluar']);
        $table->string('kategori', 50); // bahan_baku, operasional, modal, penarikan, setoran_shift, lainnya
        $table->string('keterangan');
        $table->string('nama_barang')->nullable();
        $table->string('satuan', 30)->nullable();
        $table->decimal('qty', 10, 2)->nullable();
        $table->decimal('jumlah', 12, 2); // total rupiah
        $table->string('bukti_url')->nullable();
        $table->foreignId('karyawan_id')->constrained('karyawans');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas_transaksis');
    }
};
