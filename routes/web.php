<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\TransactionController;

Route::get('/', fn() => redirect()->route('login'));


// 🔑 AUTH ROUTES
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'doLogin']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// 🖥️ DASHBOARD
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
});


// 👑 ADMIN ONLY
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('outlets', OutletController::class);
    Route::resource('packages', PackageController::class);
});


// 👑 ADMIN & 💼 KASIR
Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    // Pelanggan
    Route::resource('customers', CustomerController::class);

    // Transaksi
    Route::resource('transactions', TransactionController::class);
});


// 📊 REPORT (admin, kasir, owner)
Route::middleware(['auth', 'role:admin,kasir,owner'])->group(function () {
    Route::get('report', [ReportController::class, 'index'])->name('report.index');
    Route::get('report/today', [ReportController::class, 'today'])->name('report.today');
    Route::get('report/monthly', [ReportController::class, 'monthly'])->name('report.monthly');
    Route::get('transactions/{id}/print', [TransactionController::class, 'print'])->name('transactions.print');
});



// 👤 PROFILE & ACTIVITY LOG
Route::middleware('auth')->group(function () {
    Route::view('/profile', 'profile.show')->name('profile');
    Route::view('/settings', 'settings.index')->name('settings');

    // ✅ Log Aktivitas
    Route::middleware(['role:admin,owner'])->group(function () {
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity.logs');
    });

    Route::get('/report', [ReportController::class, 'index']);
    Route::get('/report/pdf', [ReportController::class, 'exportPdf'])->name('report.pdf');
});
