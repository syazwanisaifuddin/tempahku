<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingLookupController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public booking flow
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');

Route::get('/book/{service}', [BookingController::class, 'create'])->name('bookings.create');
Route::get('/book/{service}/details', [BookingController::class, 'details'])->name('bookings.details');
Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('bookings.store');

// Customers reach these through signed links (confirmation redirect, email, or lookup).
Route::middleware('signed')->group(function () {
    Route::get('/my-booking/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/my-booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::get('/manage', [BookingLookupController::class, 'create'])->name('lookup.create');
Route::post('/manage', [BookingLookupController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('lookup.store');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('services', Admin\ServiceController::class)->except('show');

    Route::get('/availability', [Admin\AvailabilityController::class, 'edit'])->name('availability.edit');
    Route::put('/availability/hours', [Admin\AvailabilityController::class, 'updateHours'])->name('availability.hours');
    Route::post('/availability/blocked-dates', [Admin\AvailabilityController::class, 'storeBlockedDate'])->name('blocked-dates.store');
    Route::delete('/availability/blocked-dates/{blockedDate}', [Admin\AvailabilityController::class, 'destroyBlockedDate'])->name('blocked-dates.destroy');

    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
});
