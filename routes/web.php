<?php

use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\CityController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\InvoiceController;
use Illuminate\Support\Facades\Route;



Route::get('/', [HomeController::class, 'index'])->name('home');

// تفاصيل الفعالية
Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');

Route::get('/cities', [CityController::class, 'index'])
    ->name('cities.index');

Route::prefix('booking')->name('booking.')->group(function () {

    Route::get('/{event}', [BookingController::class, 'show'])
        ->name('show');

    Route::post('/{event}/continue', [BookingController::class, 'continue'])
        ->name('continue');

    Route::get('/{event}/review', [BookingController::class, 'review'])
        ->name('review');

    Route::post('/{event}/confirm', [BookingController::class, 'confirm'])
        ->name('confirm');

    Route::get('/{event}/payment/{booking}', [BookingController::class, 'payment'])
        ->name('payment');
});

Route::post('/payment/verify/{booking}', [BookingController::class, 'verify'])
    ->name('payment.verify');

Route::get('/booking/{booking}/invoice', [InvoiceController::class, 'show'])
    ->name('booking.invoice');

Route::post(
    '/booking/{booking}/verification-notice',
    [BookingController::class, 'sendVerificationNotice']
)->name('booking.verification.notice');



require __DIR__ . '/admin.php';
