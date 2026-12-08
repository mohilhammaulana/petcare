<?php

use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AnimalTypeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KeeperBookingController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::resource('jenis-hewan', AnimalTypeController::class)->except('show')->parameters(['jenis-hewan' => 'animalType'])->names('animal-types');
        Route::resource('kamar', RoomController::class)->except('show')->parameters(['kamar' => 'room'])->names('rooms');

        Route::prefix('admin/pemesanan')->name('admin.bookings.')->group(function () {
            Route::get('/', [AdminBookingController::class, 'index'])->name('index');
            Route::get('/{booking}', [AdminBookingController::class, 'show'])->whereNumber('booking')->name('show');
            Route::post('/{booking}/konfirmasi', [AdminBookingController::class, 'confirm'])->whereNumber('booking')->name('confirm');
            Route::post('/{booking}/tolak', [AdminBookingController::class, 'reject'])->whereNumber('booking')->name('reject');
        });
    });

    Route::middleware('role:user')->group(function () {
        Route::resource('hewan-saya', PetController::class)->except('show')->parameters(['hewan-saya' => 'pet'])->names('pets');
        Route::get('/pemesanan', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/pemesanan/buat', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/pemesanan', [BookingController::class, 'store'])->name('bookings.store');
        Route::get('/pemesanan/{booking}', [BookingController::class, 'show'])->whereNumber('booking')->name('bookings.show');
    });

    Route::middleware('role:keeper')->get('/keeper/pemesanan', [KeeperBookingController::class, 'index'])->name('keeper.bookings.index');
});
