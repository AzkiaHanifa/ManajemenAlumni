<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracer_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained('alumnis')->onDelete('cascade');
            $table->enum('status_saat_ini', ['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja']);
            $table->string('nama_instansi')->nullable()->comment('Nama perusahaan/kampus');
            $table->string('posisi_jabatan')->nullable();
            $table->string('bidang_studi')->nullable()->comment('Jurusan kuliah jika melanjutkan');
            $table->enum('kesesuaian_jurusan', ['sangat_sesuai', 'sesuai', 'kurang_sesuai', 'tidak_sesuai'])->nullable();
            $table->enum('rentang_pendapatan', [
                'belum_berpendapatan',
                'dibawah_2jt',
                '2jt_4jt',
                '4jt_6jt',
                'diatas_6jt'
            ])->nullable();
            $table->text('deskripsi_pekerjaan')->nullable();
            $table->integer('lama_tunggu_kerja')->nullable()->comment('Bulan sejak lulus hingga bekerja/kuliah');
            $table->boolean('sudah_diverifikasi')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracer_studies');
    }
};
