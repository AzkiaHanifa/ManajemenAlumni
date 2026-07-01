<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use App\Models\Alumni;
use App\Models\LowonganKerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ──────────────────────────────────────────────────────────────
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('admin123'),
                'role'     => Role::Admin,
            ]
        );

        User::updateOrCreate(
            ['email' => 'kepsek@gmail.com'],
            [
                'name'     => 'Drs. H. Budi Santoso, M.Pd.',
                'password' => Hash::make('kepsek123'),
                'role'     => Role::KepalaSekolah,
            ]
        );

        // ── Alumni ─────────────────────────────────────────────────────────────
        $alumniData = [
            ['Andi Prasetyo',    1011223344, 2022, 'bekerja',       'RPL'],
            ['Siti Rahma',       1022334455, 2022, 'kuliah',        'TKJ'],
            ['Budi Hartono',     1033445566, 2021, 'wirausaha',     'AK'],
            ['Dewi Kusuma',      1044556677, 2021, 'bekerja',       'RPL'],
            ['Fajar Nugroho',    1055667788, 2023, 'belum_bekerja', 'TKJ'],
            ['Rina Safitri',     1066778899, 2022, 'kuliah',        'AK'],
            ['Doni Setiawan',    1077889900, 2020, 'bekerja',       'RPL'],
            ['Putri Wulandari',  1088990011, 2023, 'wirausaha',     'AP'],
            ['Rizky Firmansyah', 1099001122, 2021, 'bekerja',       'TKJ'],
            ['Laila Nur',        1000112233, 2022, 'kuliah',        'AK'],
        ];

        foreach ($alumniData as [$nama, $nisn, $tahun, $status, $jurusan]) {
            Alumni::updateOrCreate(
                ['nisn' => $nisn],
                [
                    'nama'            => $nama,
                    'tahun_lulus'     => $tahun,
                    'status'          => $status,
                    'total_legalisir' => 0,
                    'jurusan'         => $jurusan,
                ]
            );
        }

        // ── Akun alumni contoh (Andi Prasetyo) ────────────────────────────────
        $alumniAndi = Alumni::where('nisn', 1011223344)->first();
        if ($alumniAndi) {
            User::updateOrCreate(
                ['email' => 'alumni@gmail.com'],
                [
                    'name'      => $alumniAndi->nama,
                    'password'  => Hash::make('alumni123'),
                    'role'      => Role::Alumni,
                    'alumni_id' => $alumniAndi->id,
                ]
            );
        }

        // ── Lowongan ───────────────────────────────────────────────────────────
        $lowongans = [
            [
                'judul_posisi'      => 'Staff IT & Jaringan',
                'nama_perusahaan'   => 'PT Teknologi Nusantara',
                'lokasi'            => 'Bandung',
                'tipe'              => 'lowongan_kerja',
                'deskripsi'         => 'Lowongan untuk posisi Staff IT minimal SMK/SMA jurusan TI atau RPL. Pengalaman 0–1 tahun dipersilakan melamar.',
                'batas_pendaftaran' => '2026-08-31',
            ],
            [
                'judul_posisi'      => 'Beasiswa Prestasi S1',
                'nama_perusahaan'   => 'Yayasan Pendidikan Maju',
                'lokasi'            => 'Seluruh Indonesia',
                'tipe'              => 'beasiswa',
                'deskripsi'         => 'Beasiswa penuh S1 untuk lulusan SMA/SMK berprestasi. Menanggung biaya kuliah, biaya hidup, dan tunjangan buku.',
                'batas_pendaftaran' => '2026-09-15',
            ],
            [
                'judul_posisi'      => 'Magang Marketing Digital',
                'nama_perusahaan'   => 'PT Maju Bersama',
                'lokasi'            => 'Jakarta (Remote)',
                'tipe'              => 'magang',
                'deskripsi'         => 'Program magang 3 bulan di divisi marketing digital untuk fresh graduate SMA/SMK. Mendapat sertifikat dan uang saku.',
                'batas_pendaftaran' => '2026-07-30',
            ],
        ];

        foreach ($lowongans as $l) {
            LowonganKerja::updateOrCreate(
                [
                    'judul_posisi'    => $l['judul_posisi'],
                    'nama_perusahaan' => $l['nama_perusahaan'],
                ],
                array_merge($l, ['posted_by' => $admin->id, 'is_aktif' => true])
            );
        }

        $this->command->info('✅ Seeding selesai!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',          'admin@gmail.com',    'admin123'],
                ['Kepala Sekolah', 'kepsek@gmail.com',   'kepsek123'],
                ['Alumni (contoh)','alumni@gmail.com',   'alumni123'],
            ]
        );
    }
}
