<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PreparationChecklistController;
use App\Http\Controllers\PublicBookingCheckController;
use App\Http\Controllers\Staff\ArticleController as StaffArticleController;
use App\Http\Controllers\Staff\CancellationController;
use App\Http\Controllers\Staff\CheckInOutController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\RoomController as StaffRoomController;
use App\Http\Controllers\User\AccountController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\RoomController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rute aplikasi Atara Glamping: beranda publik, alur autentikasi (login/logout),
| serta dashboard ringkasan akun terpisah berdasarkan role (User, Staff, Admin).
|
*/

// Rute Publik
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/cek-reservasi', PublicBookingCheckController::class)->name('booking.check');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/persiapan-glamping', PreparationChecklistController::class)
    ->name('preparation.checklist');

// Rute Tamu (Guest Only)
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

// Rute Terautentikasi (Auth Only)
Route::middleware('auth')->group(function (): void {
    // Role Dispatcher untuk rute /dashboard
    Route::get('/dashboard', function (Request $request) {
        $role = $request->user()?->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        return app(UserDashboardController::class)($request);
    })->name('dashboard');

    // Rute Khusus Peran Tamu (User Role)
    Route::middleware('role:user')->prefix('dashboard')->group(function (): void {
        Route::get('/rooms', RoomController::class)->name('dashboard.rooms');
        Route::get('/rooms/{room}/book', [BookingController::class, 'create'])->name('dashboard.rooms.book');
        Route::post('/rooms/{room}/book', [BookingController::class, 'store'])->name('dashboard.rooms.reserve');
        Route::get('/bookings', [BookingController::class, 'index'])->name('dashboard.bookings');
        Route::get('/bookings/{code}', [BookingController::class, 'show'])->name('dashboard.bookings.show');
        Route::get('/cards', [BookingController::class, 'cards'])->name('dashboard.cards');
        Route::get('/payments', [BookingController::class, 'payments'])->name('dashboard.payments');
        Route::post('/bookings/{code}/pay', [BookingController::class, 'pay'])->name('dashboard.bookings.pay');
        Route::post('/bookings/{code}/discard', [BookingController::class, 'discard'])->name('dashboard.bookings.discard');
        Route::post('/bookings/{code}/cancellation', [BookingController::class, 'cancellation'])->name('dashboard.bookings.cancellation');
        Route::get('/profile', [AccountController::class, 'edit'])->name('dashboard.profile');
        Route::patch('/profile', [AccountController::class, 'update'])->name('dashboard.profile.update');
        Route::patch('/profile/password', [AccountController::class, 'password'])->name('dashboard.profile.password');
    });

    // Rute Khusus Peran Staf Operasional & Supervisi Admin
    Route::middleware('role:staff,admin')->prefix('staff')->group(function (): void {
        Route::get('/dashboard', StaffDashboardController::class)->name('staff.dashboard');
        Route::resource('rooms', StaffRoomController::class)
            ->except(['show'])
            ->names([
                'index' => 'staff.rooms.index',
                'create' => 'staff.rooms.create',
                'store' => 'staff.rooms.store',
                'edit' => 'staff.rooms.edit',
                'update' => 'staff.rooms.update',
                'destroy' => 'staff.rooms.destroy',
            ]);

        // Manajemen artikel oleh Staff.
        Route::resource('articles', StaffArticleController::class)
            ->except(['show'])
            ->names([
                'index' => 'staff.articles.index',
                'create' => 'staff.articles.create',
                'store' => 'staff.articles.store',
                'edit' => 'staff.articles.edit',
                'update' => 'staff.articles.update',
                'destroy' => 'staff.articles.destroy',
            ]);

        // Operasional check-in dan check-out.
        Route::get('/check-in-out', [CheckInOutController::class, 'index'])
            ->name('staff.checkin.index');

        Route::post('/bookings/{booking}/check-in', [CheckInOutController::class, 'checkIn'])
            ->name('staff.checkin.process');

        Route::post('/bookings/{booking}/demo-check-in', [CheckInOutController::class, 'demoCheckIn'])
            ->name('staff.checkin.demo');

        Route::post('/bookings/{booking}/check-out', [CheckInOutController::class, 'checkOut'])
            ->name('staff.checkout.process');

        Route::post('/bookings/{booking}/demo-check-out', [CheckInOutController::class, 'demoCheckOut'])
            ->name('staff.checkout.demo');

        // Manajemen pengajuan pembatalan reservasi.
        Route::get('/cancellations', [CancellationController::class, 'index'])
            ->name('staff.cancellations.index');

        Route::post('/cancellations/{cancellationRequest}/approve', [CancellationController::class, 'approve'])
            ->name('staff.cancellations.approve');

        Route::post('/cancellations/{cancellationRequest}/reject', [CancellationController::class, 'reject'])
            ->name('staff.cancellations.reject');

    });

    // Rute Khusus Administrator Sistem (Admin Role)
    Route::middleware('role:admin')->prefix('admin')->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class)->name('admin.dashboard');
        Route::get('/logs', ActivityLogController::class)->name('admin.logs');
        Route::resource('users', AdminUserController::class)
            ->except('show')
            ->names('admin.users');
    });

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
