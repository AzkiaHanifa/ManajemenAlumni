<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job_vacancies';

    protected $fillable = [
        'title',
        'company',
        'description',
        'location',
        'salary_range',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
