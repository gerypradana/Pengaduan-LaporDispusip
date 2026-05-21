<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserReportController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SuperAdmin\LaporanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Landing Page)
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/pengaduan', [LandingController::class, 'formPengaduan'])->name('pengaduan.form');
Route::post('/pengaduan/simpan-sementara', [LandingController::class, 'storeTempPengaduan'])->name('pengaduan.store-temp');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| USER ROUTES - Role: user
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    // Dashboard mengarah ke index laporan
    Route::get('/dashboard', [UserReportController::class, 'index'])->name('dashboard');

    // CRUD Laporan
    Route::resource('reports', UserReportController::class);
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES - Role: petugas, admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:petugas,admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Petugas (10 laporan terbaru)
    Route::get('/dashboard', [AdminReportController::class, 'dashboard'])->name('dashboard');

    // Laporan
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/edit', [AdminReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{report}', [AdminReportController::class, 'update'])->name('reports.update');
    Route::patch('/reports/{report}/status', [AdminReportController::class, 'updateStatus'])->name('reports.update-status');
    Route::delete('/reports/{report}', [AdminReportController::class, 'destroy'])->name('reports.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES - Role: admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    // Manajemen User
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::get('/users/create', [SuperAdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [SuperAdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}', [SuperAdminController::class, 'showUser'])->name('users.show');
    Route::get('/users/{user}/edit', [SuperAdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [SuperAdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [SuperAdminController::class, 'destroyUser'])->name('users.destroy');

    // Manajemen Laporan
    Route::get('/reports', [SuperAdminController::class, 'reports'])->name('reports');
    Route::get('/reports/{report}', [SuperAdminController::class, 'showReport'])->name('reports.show');
    Route::delete('/reports/{report}', [SuperAdminController::class, 'destroyReport'])->name('reports.destroy');
});

/*
|--------------------------------------------------------------------------
| Profile Routes (Semua role bisa akses)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/admin/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

Route::get('/clear-config', function () {
    $configCachePath = base_path('bootstrap/cache/config.php');
    if (file_exists($configCachePath)) {
        if (unlink($configCachePath)) {
            return "Cache config berhasil dihapus!";
        }
        return "Gagal menghapus file cache config.";
    }
    return "Tidak ada cache config yang perlu dihapus (konfigurasi tidak dicache).";
});
