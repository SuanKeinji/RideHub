<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\PersonalInfoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CarOwnerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarFilterController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('welcome'));
Route::view('/terms-and-conditions', 'terms-and-conditions')->name('terms-and-conditions');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');

// Authentication
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', fn() => view('auth.register'));
Route::post('/register', [AuthController::class, 'register']);

Route::get('/forgot-password', fn() => view('forgot-password'))->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.email');

Route::get('/reset-password', fn() => view('reset-password', ['request' => request()]))->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'updatePassword'])->name('password.update');

// Payment success callback (needs to be public for PayMongo redirect)
Route::get('/payment-success', [BookingController::class, 'paymentSuccess'])->name('payment-success');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin-login', fn() => view('auth.admin-login'))->name('admin.login');
Route::post('/admin-login', [AuthController::class, 'login'])->name('admin.login.post');

Route::middleware('auth:admin')->group(function () {
Route::get('/admin-dashboard', [AdminController::class, 'dashboard'])->name('admin-dashboard');

    // Reports
    Route::post('/admin/reports/{id}/warn', [AdminController::class, 'warnReport'])->name('admin.report.warn');
    Route::post('/admin/reports/{id}/ban', [AdminController::class, 'banReport'])->name('admin.report.ban');
    Route::get('/admin/reports/user/{userId}', [AdminController::class, 'viewUserReports'])->name('admin.view.user.reports');
    Route::get('/admin/reported-customers', [AdminController::class, 'viewReportedCustomers'])->name('admin.reported-customers');
    Route::get('/admin/reported-car-owners', [AdminController::class, 'viewReportedCarOwners'])->name('admin.reported-car-owners');
    Route::post('/admin/users/{userId}/ban', [AdminController::class, 'banUser'])->name('admin.ban.user');

    // Admin lists
    Route::get('/admin/car-owners-list', [AdminController::class, 'listAllCarOwners'])->name('admin.car-owners.list');
    Route::get('/admin/customers-list', [AdminController::class, 'listAllCustomers'])->name('admin.customers.list');
    Route::get('/admin/cars-list', [AdminController::class, 'listAllCars'])->name('admin.cars.list');
    Route::get('/admin/active-bookings-list', [AdminController::class, 'listActiveBookings'])->name('admin.active-bookings.list');
    Route::get('/admin/cancelled-bookings-list', [AdminController::class, 'listCancelledBookings'])->name('admin.cancelled-bookings.list');
    Route::get('/admin/banned-users', [AdminController::class, 'listBannedUsers'])->name('admin.banned-users');

    // Logout
    Route::post('/admin/logout', function () {
        Auth::guard('admin')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('admin.logout');
});



/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Dashboard redirect based on user type
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->user_type === 'car_owner') {
            return redirect()->route('car-owner-dashboard');
        } elseif ($user->user_type === 'customer') {
            return redirect()->route('car-filter-dashboard');
        } else {
            return redirect('/personal-info');
        }
    })->name('dashboard');

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Car Owner Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('is_car_owner')->group(function () {
        Route::get('/car-owner-dashboard', [CarOwnerController::class, 'index'])->name('car-owner-dashboard');
        Route::get('/car-owner-bookings', [CarOwnerController::class, 'viewBookings'])->name('car-owner-bookings');
        Route::post('/car-owner-bookings/{booking_id}/complete', [CarOwnerController::class, 'completeBooking'])->name('car-owner-bookings.complete');
        Route::get('/car-owner-cancellations', [CarOwnerController::class, 'viewCancellations'])->name('car-owner-cancellations');
        Route::post('/car-owner-cancellations/{booking_id}/handle', [CarOwnerController::class, 'handleCancellation'])->name('car-owner-cancellations.handle');

        // ✅ Fixed routes for car owner
        Route::get('/manage-cars', [CarController::class, 'viewCarListings'])->name('manage.cars');
        Route::get('/view-car-listings', [CarController::class, 'viewCarListings'])->name('view-car-listings'); // <-- added this alias

        Route::get('/add-vehicle', fn() => view('manage-cars'))->name('add.vehicle');
        Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
        Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
        Route::get('/cars/create', [CarController::class, 'create'])->name('cars.create');
        Route::put('/cars/{vehicle_id}/availability', [CarController::class, 'updateAvailability'])->name('cars.update-availability');
        Route::get('/vehicle-registration-success', [CarController::class, 'vehicleRegistrationSuccess'])->name('vehicle-registration-success');
        Route::post('/store-vehicle-session', [CarController::class, 'storeVehicleSession'])->name('store-vehicle-session');
        Route::get('/car-registration-payment', function () {
            return view('car-registration-payment');
        })->name('car-registration-payment');
        Route::post('/confirm-vehicle-registration', [CarController::class, 'confirmVehicleRegistration'])->name('confirm-vehicle-registration');
        Route::get('/view-rented-cars', [CarController::class, 'viewRentedCars'])->name('view-rented-cars');
    });

    /*
    |--------------------------------------------------------------------------
    | Customer Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('is_customer')->group(function () {
        Route::get('/customer-profile', [CustomerController::class, 'profile'])->name('customer-profile');
        Route::post('/customer-profile/update-avatar', [CustomerController::class, 'updateAvatar'])->name('customer-profile.update-avatar');
        Route::get('/reservation-lists', [CustomerController::class, 'viewReservations'])->name('reservation-lists');
        Route::get('/transaction-history', [CustomerController::class, 'viewTransactionHistory'])->name('transaction-history');
        Route::get('/view-reservations-by-vehicle/{vehicle_id}', [CustomerController::class, 'viewReservationsByVehicle'])->name('view-reservations-by-vehicle');
        Route::get('/view-reservation/{booking_id}', [CustomerController::class, 'viewReservation'])->name('view-reservation');
        route::get('/cancel-booking/{booking_id}', [CustomerController::class, 'cancelBooking'])->name('cancel-booking');
        Route::post('/cancel-booking/{booking_id}', [CustomerController::class, 'processCancelForm'])->name('cancel.booking');
        Route::get('/booking/{id}/cancel', [BookingController::class, 'cancelForm'])
             ->name('cancel.booking.form');

        // Customer dashboard
        Route::get('/car-filter-dashboard', [CarFilterController::class, 'index'])->name('car-filter-dashboard');
        Route::post('/car-filter-dashboard', [CarFilterController::class, 'filter'])->name('car-filter.filter');
    });

    /*
    |--------------------------------------------------------------------------
    | Shared Routes (for both)
    |--------------------------------------------------------------------------
    */
    Route::get('/browse-available-cars', [CarController::class, 'browseAvailableCars'])->name('browse-available-cars');

    // Booking process
    Route::get('/view-reservations/{vehicle_id}', [BookingController::class, 'showBookingForm'])->name('view-reservations');
    Route::post('/submit-booking', [BookingController::class, 'submitBooking'])->name('submit-booking');
    Route::get('/review-booking', [BookingController::class, 'showReviewBooking'])->name('review-booking');
    Route::get('/final-booking', [BookingController::class, 'showFinalBooking'])->name('final-booking');
    Route::post('/final-booking', [BookingController::class, 'finalBooking'])->name('final-booking.post');
    Route::post('/confirm-booking', [BookingController::class, 'confirmBooking'])->name('confirm-booking');

    // Stats
    Route::get('/stats', [StatsController::class, 'index'])->name('stats.page');

    // Transaction History (for both customers and car owners)
    Route::get('/transaction-history', [CustomerController::class, 'viewTransactionHistory'])->name('transaction-history');

    // Personal info
    Route::get('/personal-info', [PersonalInfoController::class, 'show'])->name('personal-info.show');
    Route::post('/personal-info', [PersonalInfoController::class, 'store'])->name('personal-info.store');
    Route::get('/account-details', [PersonalInfoController::class, 'showAccountDetails'])->name('account-details.show');
    Route::put('/account-details', [PersonalInfoController::class, 'updateAccountDetails'])->name('account-details.update');
    Route::get('/carowner-account-details', [PersonalInfoController::class, 'showCarOwnerAccountDetails'])->name('carowner-account-details.show');
    Route::put('/carowner-account-details', [PersonalInfoController::class, 'updateCarOwnerAccountDetails'])->name('carowner-account-details.update');

    // Report Customer (for customers)
    Route::get('/report-customer', [AdminController::class, 'showReportForm'])->name('report.customer');

    // Report Car Owner (for car owners)
    Route::get('/report-car-owner', [AdminController::class, 'showReportForm'])->name('report.car-owner');

    Route::post('/report-customer', [AdminController::class, 'submitReport'])->name('report.customer.submit');
});
