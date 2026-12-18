<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlaceholderController;
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;
Use App\Http\Controllers\OnboardingController;

Route::get('/', fn () => redirect()->route('splash'));
Route::get('/mulai', [OnboardingController::class, 'splash'])->name('splash');
Route::get('/onboarding/{nomor}', [OnboardingController::class, 'langkah'])->whereNumber('nomor')->name('onboarding');

Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'proses'])->middleware('throttle:10,1')->name('proseslogin');
Route::post('/logout', [AuthController::class, 'keluar'])->name('logout');

// Satu grup per role. Halaman yang belum dibuat otomatis memakai halaman sementara.
foreach (['ormawa', 'bem', 'dpm', 'pembina', 'admin'] as $role) {
    Route::prefix($role)->name($role.'.')->middleware(CekRole::class.':'.$role)->group(function () use ($role) {
        Route::get('/', [DashboardController::class, 'index'])->defaults('role', $role)->name('dashboard');
        Route::get('/{halaman}', PlaceholderController::class)->defaults('role', $role)->name('halaman');
    });
}
