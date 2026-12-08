<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_online_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_online_id')->constrained('pesanan_onlines')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produks')->cascadeOnDelete();
            
            // Snapshot nama & harga saat transaksi terjadi
            $table->string('nama_produk');
            $table->decimal('harga_satuan', 12, 2);
            $table->integer('qty');
            $table->decimal('subtotal', 12, 2);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_online_details');
    }
};