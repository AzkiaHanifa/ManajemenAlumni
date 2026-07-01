<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumnis';

    protected $fillable = [
        'nama', 'nisn', 'tahun_lulus', 'status', 'total_legalisir',
        'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
        'alamat', 'no_telepon', 'email',
        'jurusan', 'foto_profil',
    ];

    protected $casts = [
        'nisn'          => 'integer',
        'tanggal_lahir' => 'date',
    ];

    public function tracerStudy()
    {
        return $this->hasOne(TracerStudy::class, 'alumni_id');
    }

    public function legalisirs()
    {
        return $this->hasMany(LegalisirDokumen::class, 'alumni_id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'alumni_id');
    }

    public function getLabelStatusAttribute(): array
    {
        return match($this->status) {
            'bekerja'       => ['label' => 'Bekerja', 'class' => 'status-badge bekerja'],
            'kuliah'        => ['label' => 'Kuliah', 'class' => 'status-badge kuliah'],
            'wirausaha'     => ['label' => 'Wirausaha', 'class' => 'status-badge wirausaha'],
            'belum_bekerja' => ['label' => 'Belum Bekerja', 'class' => 'status-badge belum_bekerja'],
            default         => ['label' => '-', 'class' => 'status-badge'],
        };
    }
}
