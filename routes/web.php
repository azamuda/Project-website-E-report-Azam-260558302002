<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EreportPageController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EreportPageController::class, 'home'])->name('home');
Route::get('/login', [EreportPageController::class, 'login'])->name('login');
Route::get('/register', [EreportPageController::class, 'register'])->name('register');
Route::get('/warga/dashboard', [EreportPageController::class, 'wargaDashboard'])->name('warga.dashboard');
Route::get('/admin/dashboard', [EreportPageController::class, 'adminDashboard'])->name('admin.dashboard');

Route::prefix('api')->group(function (): void {
    Route::get('/laporans', [LaporanController::class, 'index'])->name('laporans.index');
    Route::get('/laporans/track/{kode}', [LaporanController::class, 'track'])->name('laporans.track');

    Route::get('/auth/csrf', [AuthController::class, 'csrf'])->name('auth.csrf');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('auth.login');
    Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/auth/demo', [AuthController::class, 'demo'])->name('auth.demo');
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

    Route::middleware('auth')->group(function (): void {
        Route::get('/laporans/export', [LaporanController::class, 'export'])->name('laporans.export');
        Route::post('/laporans', [LaporanController::class, 'store'])->name('laporans.store');
        Route::match(['put', 'post'], '/laporans/{laporan}', [LaporanController::class, 'update'])->name('laporans.update');
        Route::delete('/laporans/{laporan}', [LaporanController::class, 'destroy'])->name('laporans.destroy');
        Route::post('/laporans/{laporan}/respond', [LaporanController::class, 'respond'])->name('laporans.respond');
        Route::post('/laporans/{laporan}/comments', [LaporanController::class, 'comment'])->name('laporans.comments');

        Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
        Route::patch('/petugas/{petugas}/toggle', [PetugasController::class, 'toggle'])->name('petugas.toggle');
        Route::post('/petugas/{petugas}/assign', [PetugasController::class, 'assign'])->name('petugas.assign');

        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
