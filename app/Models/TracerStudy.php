<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TracerStudy extends Model
{
    use HasFactory;

    protected $fillable = [
        'alumni_id', 'status_saat_ini', 'nama_instansi', 'posisi_jabatan',
        'bidang_studi', 'kesesuaian_jurusan', 'rentang_pendapatan',
        'deskripsi_pekerjaan', 'lama_tunggu_kerja', 'sudah_diverifikasi',
    ];

    protected $casts = [
        'sudah_diverifikasi' => 'boolean',
    ];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }

    public function getLabelStatusAttribute(): string
    {
        return match($this->status_saat_ini) {
            'bekerja' => 'Bekerja',
            'kuliah' => 'Melanjutkan Kuliah',
            'wirausaha' => 'Wirausaha',
            'belum_bekerja' => 'Belum Bekerja',
            default => '-',
        };
    }

    public function getLabelPendapatanAttribute(): string
    {
        return match($this->rentang_pendapatan) {
            'belum_berpendapatan' => 'Belum Berpendapatan',
            'dibawah_2jt' => 'Di bawah Rp 2.000.000',
            '2jt_4jt' => 'Rp 2.000.000 – 4.000.000',
            '4jt_6jt' => 'Rp 4.000.000 – 6.000.000',
            'diatas_6jt' => 'Di atas Rp 6.000.000',
            default => '-',
        };
    }
}
