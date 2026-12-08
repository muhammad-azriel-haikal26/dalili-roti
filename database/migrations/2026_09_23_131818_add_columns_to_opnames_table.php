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
    Schema::table('opnames', function (Blueprint $table) {
        $table->foreignId('shift_id')->after('id')->constrained('shifts');
        $table->timestamp('waktu')->after('shift_id')->useCurrent();
        $table->foreignId('dilakukan_oleh')->after('waktu')->constrained('karyawans');
        $table->string('catatan')->after('dilakukan_oleh')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::table('opnames', function (Blueprint $table) {
        $table->dropForeign(['shift_id']);
        $table->dropForeign(['dilakukan_oleh']);
        $table->dropColumn(['shift_id', 'waktu', 'dilakukan_oleh', 'catatan']);
    });
    }
};
