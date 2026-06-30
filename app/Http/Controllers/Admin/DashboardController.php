<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::count();
        $totalAlumni = User::role('Alumni')->count();
        $totalActive = User::where('is_active', true)->count();

        return view('admin.dashboard', compact('totalUsers', 'totalAlumni', 'totalActive'));
    }
}
