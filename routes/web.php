<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarePackageController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AnimalTypeController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\KeeperCheckInController;
use App\Http\Controllers\RoomController;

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
        Route::resource('animal-types', AnimalTypeController::class)->except('show')->parameters(['animal-types' => 'animalType']);
        Route::resource('rooms', RoomController::class);
        Route::prefix('bookings')->name('bookings.')->group(function () {
            Route::get('/', [AdminBookingController::class, 'index'])->name('index');
            Route::get('/{booking}', [AdminBookingController::class, 'show'])->whereNumber('booking')->name('show');
            Route::post('/{booking}/confirm', [AdminBookingController::class, 'confirm'])->whereNumber('booking')->name('confirm');
            Route::post('/{booking}/reject', [AdminBookingController::class, 'reject'])->whereNumber('booking')->name('reject');
        });

        // T5 - Verifikasi pembayaran
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/confirm', [AdminPaymentController::class, 'confirm'])->name('payments.confirm');
        Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

        // Laporan rekap (Query Builder)
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    Route::prefix('pengguna')
            ->name('pengguna.')
        ->middleware('role:pengguna')
        ->group(function () {

            Route::get('/dashboard',
                [DashboardController::class, 'pengguna']
            )->name('dashboard');

        // T1 - Riwayat pemesanan
            Route::get('/bookings',
                [BookingController::class, 'index']
            )->name('bookings.index');

        // T1 - Form pemesanan
            Route::get('/bookings/create',
                [BookingController::class, 'create']
            )->name('bookings.create');

        // T1 - Simpan pemesanan
            Route::post('/bookings',
                [BookingController::class, 'store']
            )->name('bookings.store');

        // T1 - Detail pemesanan
            Route::get('/bookings/{booking}',
                [BookingController::class, 'show']
            )->name('bookings.show');

        // T5 - Pembayaran
            Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
            Route::get('/payments/{booking}/create', [PaymentController::class, 'create'])->name('payments.create');
            Route::post('/payments/{booking}', [PaymentController::class, 'store'])->name('payments.store');


    });



    Route::prefix('keeper')->name('keeper.')->middleware('role:keeper')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'keeper'])->name('dashboard');

        // T3 - Check-in hewan
        Route::get('/check-ins', [KeeperCheckInController::class, 'index'])->name('check-ins.index');
        Route::get('/check-ins/{booking}', [KeeperCheckInController::class, 'show'])->whereNumber('booking')->name('check-ins.show');
        Route::post('/check-ins/{booking}', [KeeperCheckInController::class, 'store'])->whereNumber('booking')->name('check-ins.store');

        // T4 - Check-out hewan
        Route::get('/checkouts', [CheckoutController::class, 'index'])->name('checkouts.index');
        Route::get('/checkouts/{booking}/create', [CheckoutController::class, 'create'])->name('checkouts.create');
        Route::post('/checkouts/{booking}', [CheckoutController::class, 'store'])->name('checkouts.store');
    });
});
