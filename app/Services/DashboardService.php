<?php

namespace App\Services;

use App\Models\Alumni;

class DashboardService
{
    public function getDashboardStats(): array
    {
        $allAlumni = Alumni::all();
        return [
            'total_alumni'     => $allAlumni->count(),
            'alumni_bekerja'   => $allAlumni->where('status', 'bekerja')->count(),
            'alumni_kuliah'    => $allAlumni->where('status', 'kuliah')->count(),
            'alumni_wirausaha' => $allAlumni->where('status', 'wirausaha')->count(),
            'belum_bekerja'    => $allAlumni->where('status', 'belum_bekerja')->count(),
            'total_legalisir'  => $allAlumni->sum('total_legalisir'),
        ];
    }
}
