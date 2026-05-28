<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\User\BookingController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [RoomController::class, 'index'])->name('home');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

// User routes (login required)
Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/success', [BookingController::class, 'success'])->name('bookings.success');
});

Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/my-bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/my-bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

});

// Admin/Staf routes (login required + Admin or Staf role)
Route::middleware(['auth', 'staf'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Monitoring
    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring');

    // Booking management
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/pending', [AdminBookingController::class, 'pending'])->name('bookings.pending');
    Route::get('/bookings/calendar', [MonitoringController::class, 'calendar'])->name('bookings.calendar');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Master data (Admin and Staf)
    Route::resource('room-types', RoomTypeController::class)->except(['show']);
    Route::resource('rooms', AdminRoomController::class)->except(['show']);
    Route::patch('rooms/{room}/toggle', [AdminRoomController::class, 'toggleStatus'])->name('rooms.toggle');
    Route::resource('facilities', FacilityController::class)->except(['show']);
    Route::patch('facilities/{facility}/toggle', [FacilityController::class, 'toggleStatus'])->name('facilities.toggle');

    // Admin-only routes
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('users/{user}/password', [UserController::class, 'updatePassword'])->name('users.update-password');

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
