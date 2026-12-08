<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_onlines', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique(); // Misal: PO-20261008-0001
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->cascadeOnDelete();
            
            $table->enum('jenis_pengambilan', ['ambil_sendiri', 'cod']);
            $table->enum('metode_bayar', ['qris', 'cash']);
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->enum('status_bayar', ['belum_bayar', 'sukses'])->default('belum_bayar');

            $table->decimal('subtotal', 12, 2);
            $table->decimal('ongkir', 12, 2)->default(0);
            $table->decimal('total', 12, 2);

            $table->text('alamat_pengiriman')->nullable(); // Terisi hanya jika jenis_pengambilan = cod
            $table->string('referensi_bayar')->nullable(); // Order ID Midtrans untuk QRIS

            // Audit staf yang memproses (Admin atau Kasir yang sedang shift)
            $table->foreignId('diproses_oleh')->nullable()->constrained('karyawans')->nullOnDelete();
            $table->timestamp('waktu_diproses')->nullable();
            $table->timestamp('waktu_selesai')->nullable();

            // Audit pembatalan / void
            $table->foreignId('dibatalkan_oleh')->nullable()->constrained('karyawans')->nullOnDelete();
            $table->text('alasan_pembatalan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_onlines');
    }
};