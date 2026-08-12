<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// ============ HALAMAN UTAMA ============
Route::get('/', function () {
    return view('welcome');
});

// ============ BREEZE AUTH ============
require __DIR__.'/auth.php';

// ============ USER AREA ============
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Kendaraan
    Route::resource('vehicles', VehicleController::class);

    // Booking
    Route::get('/booking/create', [App\Http\Controllers\User\BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [App\Http\Controllers\User\BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/history', [App\Http\Controllers\User\BookingController::class, 'history'])->name('booking.history');
    Route::get('/booking/{booking}/progress', [App\Http\Controllers\User\BookingController::class, 'progress'])->name('booking.progress');

    // Konsultasi
    Route::get('/consultations', [App\Http\Controllers\User\ConsultationController::class, 'index'])->name('consultations.index');
    Route::get('/consultations/create', [App\Http\Controllers\User\ConsultationController::class, 'create'])->name('consultations.create');
    Route::post('/consultations', [App\Http\Controllers\User\ConsultationController::class, 'store'])->name('consultations.store');
    Route::get('/consultations/{consultation}', [App\Http\Controllers\User\ConsultationController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{consultation}/message', [App\Http\Controllers\User\ConsultationController::class, 'sendMessage'])->name('consultations.message');
});

// ============ PROFILE ============
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============ ADMIN PANEL ============
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Bookings
    Route::get('/bookings', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/confirm', [App\Http\Controllers\Admin\BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/reject', [App\Http\Controllers\Admin\BookingController::class, 'reject'])->name('bookings.reject');
    Route::post('/bookings/{booking}/progress', [App\Http\Controllers\Admin\BookingController::class, 'updateProgress'])->name('bookings.progress');

    // Consultations
    Route::get('/consultations', [App\Http\Controllers\Admin\ConsultationController::class, 'index'])->name('consultations.index');
    Route::get('/consultations/{consultation}', [App\Http\Controllers\Admin\ConsultationController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{consultation}/reply', [App\Http\Controllers\Admin\ConsultationController::class, 'reply'])->name('consultations.reply');
    Route::post('/consultations/{consultation}/close', [App\Http\Controllers\Admin\ConsultationController::class, 'close'])->name('consultations.close');

    // Layanan (CRUD Service)
    Route::get('/services', [App\Http\Controllers\Admin\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [App\Http\Controllers\Admin\ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [App\Http\Controllers\Admin\ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [App\Http\Controllers\Admin\ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [App\Http\Controllers\Admin\ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [App\Http\Controllers\Admin\ServiceController::class, 'destroy'])->name('services.destroy');
    Route::post('/services/{service}/toggle', [App\Http\Controllers\Admin\ServiceController::class, 'toggle'])->name('services.toggle');

    // Pengguna
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/role', [App\Http\Controllers\Admin\UserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Promosi
    Route::get('/promotions', [App\Http\Controllers\Admin\PromotionController::class, 'index'])->name('promotions.index');
    Route::get('/promotions/create', [App\Http\Controllers\Admin\PromotionController::class, 'create'])->name('promotions.create');
    Route::post('/promotions', [App\Http\Controllers\Admin\PromotionController::class, 'store'])->name('promotions.store');
    Route::get('/promotions/{promotion}/edit', [App\Http\Controllers\Admin\PromotionController::class, 'edit'])->name('promotions.edit');
    Route::put('/promotions/{promotion}', [App\Http\Controllers\Admin\PromotionController::class, 'update'])->name('promotions.update');
    Route::delete('/promotions/{promotion}', [App\Http\Controllers\Admin\PromotionController::class, 'destroy'])->name('promotions.destroy');
    Route::post('/promotions/{promotion}/toggle', [App\Http\Controllers\Admin\PromotionController::class, 'toggle'])->name('promotions.toggle');

    // Antrean
    Route::get('/queues', [App\Http\Controllers\Admin\QueueController::class, 'index'])->name('queues.index');
    Route::post('/queues/{booking}/status', [App\Http\Controllers\Admin\QueueController::class, 'updateStatus'])->name('queues.status');

    // Laporan
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
});
