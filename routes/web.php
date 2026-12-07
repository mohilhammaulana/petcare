<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Halaman untuk Guest
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.process');
});

// Halaman untuk user yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Role Admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard',
                [DashboardController::class, 'admin'])
                ->name('dashboard');

        });

    // Role Pengguna
    Route::prefix('pengguna')
        ->name('pengguna.')
        ->middleware('role:pengguna')
        ->group(function () {

            Route::get('/dashboard',
                [DashboardController::class, 'pengguna'])
                ->name('dashboard');

        });

    // Role Keeper
    Route::prefix('keeper')
        ->name('keeper.')
        ->middleware('role:keeper')
        ->group(function () {

            Route::get('/dashboard',
                [DashboardController::class, 'keeper'])
                ->name('dashboard');

        });
});
