<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nisn')->unique();
            $table->year('tahun_lulus');
            // Status alumni: bekerja, kuliah, wirausaha, belum_bekerja
            $table->enum('status', ['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja']);
            $table->integer('total_legalisir')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
