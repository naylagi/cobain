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
        Schema::table('sidang_registrations', function (Blueprint $table) {
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->enum('status_penilaian', ['belum_dinilai', 'sebagian_dinilai', 'selesai_dinilai'])->default('belum_dinilai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sidang_registrations', function (Blueprint $table) {
            $table->dropColumn(['nilai_akhir', 'status_penilaian']);
        });
    }
};
