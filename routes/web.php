<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan import ini di atas
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GerbangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ExportController;

// REVISI: Cek status login terlebih dahulu sebelum me-redirect
Route::get('/', function () {
    if (Auth::check()) {
        // Jika sudah login, langsung oper ke dashboard masing-masing role
        if (Auth::user()->role === 'supervisor') {
            return redirect()->route('dashboard.supervisor');
        }
        return redirect()->route('dashboard.manager');
    }

    // Jika belum login, baru lempar ke halaman login
    return redirect()->route('login');
});

// ================================
// Guest
// ================================
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// ================================
// Auth
// ================================
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard Manager
    Route::middleware(['role:manager'])->group(function () {

        Route::get('/dashboard/manager', [DashboardController::class, 'manager'])
            ->name('dashboard.manager');

    });

    // Dashboard Supervisor
    Route::middleware(['role:supervisor'])->group(function () {

        Route::get('/dashboard/supervisor', [DashboardController::class, 'supervisor'])
            ->name('dashboard.supervisor');

    });

    // Ganti Password
    Route::post('/change-password', [AuthController::class, 'changePassword'])
        ->name('change-password');

    // Resource
    Route::resource('users', UserController::class);
    Route::resource('gerbangs', GerbangController::class);
    Route::resource('laporans', LaporanController::class);

    // Log Aktivitas
    Route::get('/logs', [LogActivityController::class, 'index'])
        ->name('logs.index');

    // Reset Password
    Route::post('/password-reset/request', [PasswordResetController::class, 'requestReset'])
        ->name('password.request');

    Route::post('/password-reset/{id}', [PasswordResetController::class, 'resetPassword'])
        ->name('password.reset');

    // Export
    Route::get('/export', [ExportController::class, 'index'])
        ->name('export.index');

    Route::post('/export/download', [ExportController::class, 'download'])
        ->name('export.download');
});

// ================================
// Forgot Password
// ================================
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->name('forgot-password');

Route::post('/forgot-password', [AuthController::class, 'processForgotPassword'])
    ->name('forgot-password.post');

// ================================
// Manager Reset Password User
// ================================
Route::post('/password-reset-requests/{id}/reset', [PasswordResetController::class, 'resetPasswordByManager'])
    ->name('manager.reset-user-password');