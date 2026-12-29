<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Models\Booking;
use App\Models\Review;


// =====================================
// CUSTOMER DASHBOARD
// =====================================

Route::get('/', [DashboardController::class, 'show'])
    ->name('dashboard');

Route::get('/dashboard', [DashboardController::class, 'show'])
    ->name('dashboard.page');


// =====================================
// LOGIN
// =====================================

Route::get('/login', [AuthController::class, 'loginShow'])
    ->name('login');

Route::post('/login', [AuthController::class, 'check'])
    ->name('user.login');


// =====================================
// REGISTRATION
// =====================================

Route::get('/registration', [AuthController::class, 'registrationShow'])
    ->name('registration');

Route::post('/registration', [AuthController::class, 'create'])
    ->name('user.registration');


// =====================================
// CUSTOMER PAGES
// =====================================

Route::middleware('auth')->group(function () {

    Route::get('/my-bookings', [BookingController::class, 'myBookings'])
        ->name('my.bookings');

    Route::get('/booking', [BookingController::class, 'create'])
        ->name('booking.create');

    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/profile', [BookingController::class, 'profile'])
        ->name('profile');

    Route::put('/profile', [BookingController::class, 'updateProfile'])
        ->name('profile.update');

    Route::get('/customer-feedback', [BookingController::class, 'customerFeedback'])
        ->name('customer.feedback');

    Route::post('/overall-rating', [BookingController::class, 'rate'])
        ->name('booking.rate');

    Route::get('/book-now', function () {
        return redirect()->route('booking.create');
    })->name('booking.start');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


// =====================================
// ADMIN LOGIN
// =====================================

Route::get('/admin/login', [AuthController::class, 'adminLoginShow'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLoginCheck'])
    ->name('admin.login.check');


// =====================================
// ADMIN PANEL
// =====================================

Route::middleware(['auth'])->group(function () {

    // ADMIN DASHBOARD
    Route::get('/admin/dashboard', function () {

        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $totalBookings = Booking::count();

        $todayBookings = Booking::whereDate(
            'booking_date',
            today()
        )->count();

        $monthlyBookings = Booking::whereMonth(
            'booking_date',
            now()->month
        )->whereYear(
            'booking_date',
            now()->year
        )->count();

        $totalReviews = Review::count();

        return view('admin.dashboard', compact(
            'totalBookings',
            'todayBookings',
            'monthlyBookings',
            'totalReviews'
        ));

    })->name('admin.dashboard');


    // MANAGE BOOKINGS
    Route::get('/admin/bookings', [BookingController::class, 'adminBookings'])
        ->name('admin.bookings');


    // CUSTOMER FEEDBACK
    Route::get('/admin/reviews', [BookingController::class, 'adminReviews'])
        ->name('admin.reviews');


    // UPDATE BOOKING STATUS
    Route::post('/admin/bookings/{id}/status', [BookingController::class, 'updateStatus'])
        ->name('admin.bookings.update');

});
