<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            $table->string('tempat_lahir')->nullable()->after('tahun_lulus');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('jenis_kelamin');
            $table->string('no_telepon')->nullable()->after('alamat');
            $table->string('email')->nullable()->after('no_telepon');
            $table->string('jurusan')->nullable()->after('email');
            $table->string('foto_profil')->nullable()->after('jurusan');
        });
    }

    public function down(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            $table->dropColumn(['tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','no_telepon','email','jurusan','foto_profil']);
        });
    }
};
