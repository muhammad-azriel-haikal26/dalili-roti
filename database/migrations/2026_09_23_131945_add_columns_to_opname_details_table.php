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
    Schema::table('opname_details', function (Blueprint $table) {
        $table->foreignId('opname_id')->after('id')->constrained('opnames')->cascadeOnDelete();
        $table->foreignId('produk_id')->after('opname_id')->constrained('produks');
        $table->integer('stok_sistem')->after('produk_id');
        $table->integer('stok_fisik')->after('stok_sistem');
        $table->integer('selisih')->after('stok_fisik');
    });
    }

    public function down(): void
    {
    Schema::table('opname_details', function (Blueprint $table) {
        $table->dropForeign(['opname_id']);
        $table->dropForeign(['produk_id']);
        $table->dropColumn(['opname_id', 'produk_id', 'stok_sistem', 'stok_fisik', 'selisih']);
    });
    }
};
