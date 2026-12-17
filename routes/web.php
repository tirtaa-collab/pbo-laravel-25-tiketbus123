<?php

use App\Models\Terminal;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\TerminalController;
use App\Http\Controllers\Admin\BusController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\User\BookingController as UserBookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\Admin\ReportController;

// ========================================
// HALAMAN UTAMA
// ========================================

Route::get('/', function () {
    $cities = Terminal::query()
        ->whereNotNull('city')
        ->where('city', '!=', '')
        ->distinct()
        ->orderBy('city')
        ->pluck('city');

    return view('pages.home', compact('cities'));
})->name('home');


// ========================================
// HALAMAN PENGUNJUNG (BELUM LOGIN)
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});


// ========================================
// HALAMAN PENGGUNA YANG SUDAH LOGIN
// ========================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ====================================
    // KHUSUS ADMIN
    // ====================================

    Route::middleware('role:admin')->group(function () {

        // Dashboard Admin
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');


        // CRUD Terminal
        Route::resource('admin/terminals', TerminalController::class)
            ->except(['show'])
            ->names('admin.terminals');


        // CRUD Bus
        Route::resource('admin/buses', BusController::class)
            ->except(['show'])
            ->names('admin.buses');

        // CRUD Rute
        Route::resource('admin/routes', RouteController::class)
            ->except(['show'])
            ->names('admin.routes');

        // CRUD Jadwal Perjalanan
        Route::resource('admin/schedules', ScheduleController::class)
            ->except(['show'])
            ->names('admin.schedules');

        // Data Pemesanan Tiket
        Route::get('/admin/bookings', [AdminBookingController::class, 'index'])
            ->name('admin.bookings.index');
        
        Route::get('/admin/reports', [ReportController::class, 'index'])
            ->name('admin.reports.index');

    });


    // ====================================
    // KHUSUS USER
    // ====================================

        Route::middleware('role:user')->group(function () {

            Route::get('/user/dashboard', function () {
                return view('user.dashboard');
            })->name('user.dashboard');

        // Daftar Jadwal
        Route::get('/user/schedules', [UserBookingController::class, 'schedules'])
                ->name('user.schedules.index');

        // Form Pemesanan
        Route::get('/user/schedules/{schedule}/book', [UserBookingController::class, 'create'])
            ->name('user.bookings.create');

        // Simpan Pemesanan
        Route::post('/user/bookings', [UserBookingController::class, 'store'])
            ->name('user.bookings.store');

        // Riwayat Pemesanan
        Route::get('/user/bookings', [UserBookingController::class, 'index'])
            ->name('user.bookings.index');

        Route::get('/user/bookings/{bookingId}/payment', [PaymentController::class, 'create'])
            ->name('user.payments.create');

        Route::post('/user/bookings/{bookingId}/payment', [PaymentController::class, 'store'])
            ->name('user.payments.store');

        });

});
