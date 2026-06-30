<?php

namespace App\Services;

use App\Models\Alumni;
use App\Models\Job;
use App\Models\LegalizationRequest;
use App\Models\News;
use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getAdminStats(): array
    {
        return [
            'total_alumni' => Alumni::count(),
            'total_graduation_years' => Alumni::distinct('tahun_lulus')->count('tahun_lulus'),
            'total_tracer_studies' => TracerStudy::count(),
            'total_legalization_requests' => LegalizationRequest::count(),
        ];
    }

    public function getAdminChartData(): array
    {
        $alumniByYear = Alumni::select('tahun_lulus', DB::raw('count(*) as total'))
            ->groupBy('tahun_lulus')
            ->orderBy('tahun_lulus')
            ->pluck('total', 'tahun_lulus')
            ->toArray();

        $alumniByStatus = Alumni::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $statusLabels = [
            'kuliah' => 'College',
            'bekerja' => 'Working',
            'wirausaha' => 'Entrepreneur',
            'belum_bekerja' => 'Unemployed',
        ];

        $statusData = [];
        foreach ($statusLabels as $key => $label) {
            $statusData[$label] = $alumniByStatus[$key] ?? 0;
        }

        return [
            'alumni_by_year' => [
                'labels' => array_keys($alumniByYear),
                'data' => array_values($alumniByYear),
            ],
            'alumni_by_status' => [
                'labels' => array_keys($statusData),
                'data' => array_values($statusData),
            ],
        ];
    }

    public function getOperatorStats(): array
    {
        return [
            'pending_validation' => Alumni::whereNull('user_id')->count(),
            'pending_legalization' => LegalizationRequest::where('status', 'pending')->count(),
            'total_alumni' => Alumni::count(),
        ];
    }

    public function getRecentLegalizationRequests(int $limit = 5): Collection
    {
        return LegalizationRequest::with('alumni')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getPrincipalStats(): array
    {
        return [
            'total_alumni' => Alumni::count(),
            'total_graduation_years' => Alumni::distinct('tahun_lulus')->count('tahun_lulus'),
            'total_tracer_studies' => TracerStudy::count(),
        ];
    }

    public function getPrincipalChartData(): array
    {
        return $this->getAdminChartData();
    }

    public function getAlumniStats(User $user): array
    {
        $alumni = $user->alumni;

        return [
            'has_profile' => $alumni !== null,
            'tracer_study_status' => $alumni ? $alumni->tracerStudies()->exists() : false,
            'legalization_count' => $alumni ? $alumni->legalizationRequests()->count() : 0,
            'active_vacancies' => Job::where('is_active', true)->count(),
            'latest_news' => News::where('is_published', true)->latest()->count(),
        ];
    }

    public function getAlumniProfile(User $user): ?array
    {
        $alumni = $user->alumni;

        if (! $alumni) {
            return null;
        }

        return [
            'nama' => $alumni->nama,
            'email' => $user->email,
            'jurusan' => $alumni->jurusan,
            'tahun_lulus' => $alumni->tahun_lulus,
        ];
    }
}
