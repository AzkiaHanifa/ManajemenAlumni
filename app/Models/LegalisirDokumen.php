<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalisirDokumen extends Model
{
    use HasFactory;

    protected $fillable = [
        'alumni_id', 'nomor_pengajuan', 'jenis_dokumen', 'jumlah_legalisir',
        'keperluan', 'file_ijazah', 'file_ktp', 'status',
        'catatan_operator', 'tanggal_diproses',
    ];

    protected $casts = [
        'tanggal_diproses' => 'datetime',
    ];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }

    public static function generateNomorPengajuan(): string
    {
        $prefix = 'LEG-' . date('Ymd') . '-';
        $last = static::where('nomor_pengajuan', 'like', $prefix . '%')->count();
        return $prefix . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }

    public function getLabelStatusAttribute(): array
    {
        return match($this->status) {
            'menunggu'  => ['label' => 'Menunggu', 'class' => 'status-menunggu'],
            'diproses'  => ['label' => 'Diproses', 'class' => 'status-diproses'],
            'disetujui' => ['label' => 'Disetujui', 'class' => 'status-disetujui'],
            'ditolak'   => ['label' => 'Ditolak', 'class' => 'status-ditolak'],
            default     => ['label' => '-', 'class' => ''],
        };
    }
}
