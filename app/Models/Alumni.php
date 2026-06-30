<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumnis';

    protected $fillable = [
        'user_id',
        'nama',
        'jurusan',
        'nisn',
        'tahun_lulus',
        'status',
        'phone',
        'address',
        'total_legalisir',
    ];

    protected $casts = [
        'tahun_lulus' => 'integer',
        'total_legalisir' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tracerStudies(): HasMany
    {
        return $this->hasMany(TracerStudy::class);
    }

    public function legalizationRequests(): HasMany
    {
        return $this->hasMany(LegalizationRequest::class);
    }
}
