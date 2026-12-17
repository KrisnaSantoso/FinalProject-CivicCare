<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedController;

// Beranda Publik (Tamu bisa melihat laporan tanpa login)
Route::get('/', [FeedController::class, 'index'])->name('feed.index');
Route::get('/publik/laporan/{report}', [FeedController::class, 'show'])->name('feed.show');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Wajib Login untuk buat laporan, dashboard, dan panel admin
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.exportPdf');
    Route::resource('reports', ReportController::class);

    Route::get('/admin/reports', [AdminController::class, 'index'])->name('admin.reports.index');
    Route::patch('/admin/reports/{report}/status', [AdminController::class, 'updateStatus'])->name('admin.reports.updateStatus');
    Route::delete('/admin/reports/{report}', [AdminController::class, 'destroy'])->name('admin.reports.destroy');
});
