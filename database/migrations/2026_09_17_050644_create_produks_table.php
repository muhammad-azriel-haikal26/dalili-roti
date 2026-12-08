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
    Schema::create('produks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kategori_id')->nullable()->constrained('kategoris')->nullOnDelete();
        $table->string('nama', 100);
        $table->decimal('harga', 10, 2)->default(5000);
        $table->string('foto_url')->nullable();
        $table->unsignedInteger('stok_minimum')->default(10);
        $table->unsignedInteger('kapasitas_etalase')->default(30);
        $table->integer('stok_cache')->default(0);
        $table->boolean('aktif')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
