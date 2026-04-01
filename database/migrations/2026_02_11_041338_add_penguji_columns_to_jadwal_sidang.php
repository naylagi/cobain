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
        Schema::table('jadwal_sidang', function (Blueprint $table) {
            $table->foreignId('penguji_1')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('penguji_2')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('penguji_3')->nullable()->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_sidang', function (Blueprint $table) {
            $table->dropForeign(['penguji_1']);
            $table->dropForeign(['penguji_2']);
            $table->dropForeign(['penguji_3']);
            $table->dropColumn(['penguji_1', 'penguji_2', 'penguji_3']);
        });
    }
};
