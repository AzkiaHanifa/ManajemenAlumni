<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    // Inject DashboardService melalui constructor
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index(): View
    {
        $stats = $this->dashboardService->getDashboardStats();

        return view('dashboard.index', compact('stats'));
    }
}
