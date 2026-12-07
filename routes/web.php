<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarePackageController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Halaman publik hanya baca.
Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/paket', [CarePackageController::class, 'catalog'])->name('packages.catalog');
Route::get('/paket/{carePackage}', [CarePackageController::class, 'catalogShow'])->name('packages.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('care-packages', CarePackageController::class)
            ->parameters(['care-packages' => 'carePackage']);
        // Tambahkan route M2, M3, T2 dan laporan di sini saat integrasi.
    });

    Route::prefix('pengguna')->name('pengguna.')->middleware('role:pengguna')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'pengguna'])->name('dashboard');
        // T1 pemesanan dan T5 pembayaran ditambahkan saat modul tersedia.
    });

    Route::prefix('keeper')->name('keeper.')->middleware('role:keeper')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'keeper'])->name('dashboard');
        // T3 check-in dan T4 check-out ditambahkan saat modul tersedia.
    });
});
