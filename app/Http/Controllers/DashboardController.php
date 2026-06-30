<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole('Administrator')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('Operator')) {
            return $this->operatorDashboard();
        }

        if ($user->hasRole('Kepala Sekolah')) {
            return $this->principalDashboard();
        }

        if ($user->hasRole('Alumni')) {
            return $this->alumniDashboard($user);
        }

        return view('dashboard');
    }

    private function adminDashboard(): View
    {
        $stats = $this->dashboardService->getAdminStats();
        $chartData = $this->dashboardService->getAdminChartData();

        return view('admin.dashboard', compact('stats', 'chartData'));
    }

    private function operatorDashboard(): View
    {
        $stats = $this->dashboardService->getOperatorStats();
        $recentRequests = $this->dashboardService->getRecentLegalizationRequests();

        return view('operator.dashboard', compact('stats', 'recentRequests'));
    }

    private function principalDashboard(): View
    {
        $stats = $this->dashboardService->getPrincipalStats();
        $chartData = $this->dashboardService->getPrincipalChartData();

        return view('principal.dashboard', compact('stats', 'chartData'));
    }

    private function alumniDashboard($user): View
    {
        $stats = $this->dashboardService->getAlumniStats($user);
        $profile = $this->dashboardService->getAlumniProfile($user);

        return view('alumni.dashboard', compact('stats', 'profile'));
    }
}
