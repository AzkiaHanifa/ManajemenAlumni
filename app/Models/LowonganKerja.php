<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LowonganKerja extends Model
{
    use HasFactory;

    protected $fillable = [
        'posted_by', 'judul_posisi', 'nama_perusahaan', 'lokasi',
        'tipe', 'deskripsi', 'persyaratan', 'kontak_pendaftaran',
        'batas_pendaftaran', 'is_aktif',
    ];

    protected $casts = [
        'batas_pendaftaran' => 'date',
        'is_aktif' => 'boolean',
    ];

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function getLabelTipeAttribute(): array
    {
        return match($this->tipe) {
            'lowongan_kerja' => ['label' => 'Lowongan Kerja', 'class' => 'tipe-kerja'],
            'beasiswa'       => ['label' => 'Beasiswa', 'class' => 'tipe-beasiswa'],
            'magang'         => ['label' => 'Magang', 'class' => 'tipe-magang'],
            'info_lainnya'   => ['label' => 'Info Lainnya', 'class' => 'tipe-info'],
            default          => ['label' => '-', 'class' => ''],
        };
    }

    public function isMasihAktif(): bool
    {
        if (!$this->is_aktif) return false;
        if ($this->batas_pendaftaran && $this->batas_pendaftaran->isPast()) return false;
        return true;
    }
}
