<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\TracerStudy;
use App\Models\LowonganKerja;
use Illuminate\Contracts\View\View;

class LandingPageController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_alumni'   => Alumni::count(),
            'alumni_bekerja' => Alumni::whereIn('status', ['bekerja', 'wirausaha'])->count(),
            'alumni_kuliah'  => Alumni::where('status', 'kuliah')->count(),
        ];

        $lowonganTerbaru = LowonganKerja::where('is_aktif', true)->latest()->take(3)->get();
        $alumniUnggulan  = Alumni::whereNotNull('foto_profil')->take(6)->get();

        return view('landing', compact('stats', 'lowonganTerbaru', 'alumniUnggulan'));
    }
}
