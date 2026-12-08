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
    Schema::create('opname_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('opname_id')->constrained('opnames')->cascadeOnDelete();
        $table->foreignId('produk_id')->constrained('produks');
        $table->integer('stok_sistem');
        $table->integer('stok_fisik');
        $table->integer('selisih');
        $table->timestamps();
    });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opname_details');
    }
};
