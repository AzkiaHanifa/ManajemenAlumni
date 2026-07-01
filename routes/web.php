<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\AlumniPortalController;
use App\Http\Controllers\AlumniManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\PimpinanController;
use Illuminate\Support\Facades\Route;

// ─── Landing Page ─────────────────────────────────────────────────────────────
Route::get('/', [LandingPageController::class, 'index'])->name('landing');

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterAlumni'])->name('register');
    Route::post('/register',[AuthController::class, 'registerAlumni'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Alumni Portal ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:alumni'])->prefix('portal')->name('alumni.')->group(function () {
    Route::get('/dashboard',   [AlumniPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/tracer-study',[AlumniPortalController::class, 'tracerStudyForm'])->name('tracer-study.form');
    Route::post('/tracer-study',[AlumniPortalController::class,'tracerStudyStore'])->name('tracer-study.store');
    Route::get('/legalisir',   [AlumniPortalController::class, 'legalisirForm'])->name('legalisir.form');
    Route::post('/legalisir',  [AlumniPortalController::class, 'legalisirStore'])->name('legalisir.store');
    Route::get('/karir',       [AlumniPortalController::class, 'portalKarir'])->name('portal-karir');
});

// ─── Operator / Admin ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard',  [OperatorController::class, 'dashboard'])->name('dashboard');

    // Verifikasi legalisir
    Route::get('/verifikasi', [OperatorController::class, 'verifikasiBerkas'])->name('verifikasi');
    Route::post('/verifikasi/{legalisir}', [OperatorController::class, 'updateStatusLegalisir'])->name('verifikasi.update');

    // Manajemen pengguna
    Route::get('/pengguna',                    [OperatorController::class, 'manajemenPengguna'])->name('pengguna');
    Route::patch('/pengguna/{user}/role',      [OperatorController::class, 'updateRolePengguna'])->name('pengguna.role');
    Route::patch('/pengguna/{user}/password',  [OperatorController::class, 'resetPasswordPengguna'])->name('pengguna.password');

    // Info Karir
    Route::get('/karir',                        [OperatorController::class, 'postingKarir'])->name('posting-karir');
    Route::post('/karir',                       [OperatorController::class, 'storeLowongan'])->name('karir.store');
    Route::delete('/karir/{lowongan}',          [OperatorController::class, 'deleteLowongan'])->name('karir.delete');
    Route::patch('/karir/{lowongan}/toggle',    [OperatorController::class, 'toggleLowongan'])->name('karir.toggle');

    // CRUD Data Alumni
    Route::get('/alumni',              [AlumniManagementController::class, 'index'])->name('alumni');
    Route::get('/alumni/create',       [AlumniManagementController::class, 'create'])->name('alumni.create');
    Route::post('/alumni',             [AlumniManagementController::class, 'store'])->name('alumni.store');
    Route::get('/alumni/{alumni}/edit',[AlumniManagementController::class, 'edit'])->name('alumni.edit');
    Route::put('/alumni/{alumni}',     [AlumniManagementController::class, 'update'])->name('alumni.update');
    Route::delete('/alumni/{alumni}',  [AlumniManagementController::class, 'destroy'])->name('alumni.destroy');
});

// ─── Pimpinan ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:kepala_sekolah'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
    Route::get('/dashboard', [PimpinanController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan',   [PimpinanController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/export', [PimpinanController::class, 'exportCsv'])->name('laporan.export');
});

// ─── Fallback dashboard → redirect ke portal masing-masing role ──────────────
Route::middleware('auth')->get('/dashboard', function () {
    $role = auth()->user()->role->value;
    return match(true) {
        $role === 'alumni'                           => redirect()->route('alumni.dashboard'),
        $role === 'admin'                            => redirect()->route('operator.dashboard'),
        $role === 'kepala_sekolah'                   => redirect()->route('pimpinan.dashboard'),
        default                                      => redirect('/'),
    };
})->name('dashboard');


// ─── Profil Alumni ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:alumni'])->prefix('portal')->name('alumni.')->group(function () {
    Route::get('/profil',           [\App\Http\Controllers\AlumniProfileController::class, 'show'])->name('profil');
    Route::patch('/profil/password',[\App\Http\Controllers\AlumniProfileController::class, 'updatePassword'])->name('profil.password');
});
