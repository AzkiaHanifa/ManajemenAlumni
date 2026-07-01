<?php

use Illuminate\Database\Migrations\Migration;

// Migration ini sudah tidak diperlukan karena kolom role (enum)
// dan alumni_id sudah langsung dimasukkan ke create_users_table migration.
// File ini dipertahankan agar urutan migrasi tidak error.
return new class extends Migration
{
    public function up(): void
    {
        // Sudah ditangani di create_users_table
    }

    public function down(): void
    {
        // Tidak ada yang perlu di-rollback
    }
};
