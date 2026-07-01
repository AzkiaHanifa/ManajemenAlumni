<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legalisir_dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained('alumnis')->onDelete('cascade');
            $table->string('nomor_pengajuan')->unique();
            $table->string('jenis_dokumen')->default('ijazah')->comment('ijazah, transkip, sertifikat');
            $table->integer('jumlah_legalisir')->default(1);
            $table->string('keperluan')->nullable()->comment('Melamar kerja, lanjut kuliah, dll');
            $table->string('file_ijazah')->nullable()->comment('Path file yang diupload');
            $table->string('file_ktp')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('catatan_operator')->nullable()->comment('Catatan revisi atau alasan penolakan');
            $table->timestamp('tanggal_diproses')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legalisir_dokumens');
    }
};
