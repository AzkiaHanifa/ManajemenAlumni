<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlumniManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard Statistik (Bisa dibuka Admin & Kepala Sekolah)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Manajemen Data Alumni
Route::prefix('alumni')->name('alumni.')->group(function () {
    // Lihat Daftar Tabel Alumni (Bisa diakses Admin & Kepala Sekolah)
    Route::get('/', [AlumniManagementController::class, 'index'])->name('index');

    // Proses Manipulasi Data (Hanya boleh diakses Admin, dikunci oleh Middleware 'admin_only')
    Route::middleware(['admin_only'])->group(function () {
        Route::get('/create', [AlumniManagementController::class, 'create'])->name('create');
        Route::post('/store', [AlumniManagementController::class, 'store'])->name('store');
        Route::get('/{alumni}/edit', [AlumniManagementController::class, 'edit'])->name('edit');
        Route::put('/{alumni}', [AlumniManagementController::class, 'update'])->name('update');
        Route::delete('/{alumni}', [AlumniManagementController::class, 'destroy'])->name('destroy');
    });
});