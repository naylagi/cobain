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
        Schema::create('penilaian_sidang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_registration_id')->constrained('sidang_registrations')->onDelete('cascade');
            $table->foreignId('penguji_id')->constrained('users')->onDelete('cascade');
            $table->enum('posisi_penguji', ['penguji_1', 'penguji_2', 'penguji_3']);
            $table->decimal('nilai_presentasi', 5, 2)->nullable();
            $table->decimal('nilai_materi', 5, 2)->nullable();
            $table->decimal('nilai_penguasaan', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_sidang');
    }
};
