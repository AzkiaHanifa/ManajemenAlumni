<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan_kerjas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posted_by')->constrained('users')->onDelete('cascade');
            $table->string('judul_posisi');
            $table->string('nama_perusahaan');
            $table->string('lokasi');
            $table->enum('tipe', ['lowongan_kerja', 'beasiswa', 'magang', 'info_lainnya'])->default('lowongan_kerja');
            $table->text('deskripsi');
            $table->text('persyaratan')->nullable();
            $table->string('kontak_pendaftaran')->nullable();
            $table->date('batas_pendaftaran')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan_kerjas');
    }
};
