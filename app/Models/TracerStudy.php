<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TracerStudy extends Model
{
    use HasFactory;

    protected $fillable = [
        'alumni_id',
        'current_job',
        'company',
        'salary_range',
        'status',
        'notes',
    ];

    protected $casts = [
        'salary_range' => 'decimal:2',
    ];

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }
}
