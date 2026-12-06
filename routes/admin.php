
<?php

use App\Http\Controllers\Admin\ArtistController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventImageController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SeatController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Admin\TicketTypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\VenueSectionController;
use Illuminate\Support\Facades\Route;

// LOGIN
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('admin.login.submit');

// LOGOUT
Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.access'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // إدارة المدن
        Route::resource('cities', CityController::class);

        // إدارة المسارح والأماكن
        Route::resource('venues', VenueController::class);

        Route::resource('venues.sections', VenueSectionController::class);

        Route::get(
            'venues/{venue}/sections/{section}/seats/bulk-create',
            [SeatController::class, 'bulkCreate']
        )->name('venues.sections.seats.bulk-create');

        Route::post(
            'venues/{venue}/sections/{section}/seats/bulk-store',
            [SeatController::class, 'bulkStore']
        )->name('venues.sections.seats.bulk-store');

        Route::resource('venues.sections.seats', SeatController::class);

        // إدارة الفعاليات
        Route::resource('events', EventController::class);

        // إدارة صور الفعاليات
        Route::get('events/{event}/images', [EventImageController::class, 'index'])
            ->name('events.images.index');

        Route::post('events/{event}/images', [EventImageController::class, 'store'])
            ->name('events.images.store');

        Route::patch('events/{event}/images/{image}/primary', [EventImageController::class, 'setPrimary'])
            ->name('events.images.primary');

        Route::delete('events/{event}/images/{image}', [EventImageController::class, 'destroy'])
            ->name('events.images.destroy');

        Route::put('events/{event}/images/{image}', [EventImageController::class, 'update'])
            ->name('events.images.update');

        // إدارة الفنانين
        Route::resource('artists', ArtistController::class);

        // إدارة الأنواع الموسيقية
        Route::resource('genres', GenreController::class);

        // إدارة أنواع التذاكر
        Route::resource('ticket-types', TicketTypeController::class);

        // إدارة الحجوزات
        Route::resource('bookings', BookingController::class);

        // إدارة التذاكر الصادرة
        Route::get('tickets', [TicketController::class, 'index'])
            ->name('tickets.index');

        Route::get('tickets/{ticket}', [TicketController::class, 'show'])
            ->name('tickets.show');

        // إدارة المدفوعات
        Route::get('payments', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('payments/{payment}', [PaymentController::class, 'show'])
            ->name('payments.show');

        // USERS

        Route::get('users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        Route::get('users/{user}', [UserController::class, 'show'])
            ->name('users.show');

        // ROLES & PERMISSIONS
        Route::resource('roles', RoleController::class);

        Route::get('settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::put('settings', [SettingController::class, 'update'])
            ->name('settings.update');

        Route::post('settings/telegram/test', [SettingController::class, 'testTelegram'])
            ->name('settings.telegram.test');
    });
