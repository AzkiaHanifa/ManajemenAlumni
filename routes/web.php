<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Alumni\DashboardController as AlumniDashboardController;
use App\Http\Controllers\Operator\DashboardController as OperatorDashboardController;
use App\Http\Controllers\Principal\DashboardController as PrincipalDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->intended(route('dashboard'));
    }

    return redirect()->route('login');
});

Route::middleware(['auth', 'is_active'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('Administrator')) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->hasRole('Operator')) {
            return redirect()->route('operator.dashboard');
        }
        if ($user->hasRole('Kepala Sekolah')) {
            return redirect()->route('principal.dashboard');
        }
        if ($user->hasRole('Alumni')) {
            return redirect()->route('alumni.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'is_active', 'role:Administrator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'is_active', 'role:Operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard', [OperatorDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'is_active', 'role:Kepala Sekolah'])->prefix('principal')->name('principal.')->group(function () {
    Route::get('/dashboard', [PrincipalDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'is_active', 'role:Alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [AlumniDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';
