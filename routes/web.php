<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ModuleAccessController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\AboutusController;
use App\Http\Controllers\Admin\ContactInfoController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\PageController;

use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SocialLinkController;
// use App\Http\Controllers\Admin\TeamController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\DriverManagementController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Traveller\TravellerController;
use App\Http\Controllers\Driver\DriverController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('frontend.welcome');
})->name('home');

// ---- Session-dependent API endpoints (must be in web routes for session support) ----
use App\Http\Controllers\Api\FrontendController;
Route::prefix('api')->group(function () {
    Route::post('/quick-book',       [FrontendController::class, 'quickBook'])->name('api.quick-book');
    Route::post('/traveller-login',  [FrontendController::class, 'travellerLogin'])->name('api.traveller-login');
});

// ---- Frontend Traveller Auth (public) ----
use App\Http\Controllers\Traveller\TravellerAuthController;
Route::prefix('traveller')->name('traveller.')->group(function () {
    Route::get('/login',    [TravellerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [TravellerAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [TravellerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[TravellerAuthController::class, 'register'])->name('register.submit');
    Route::post('/logout',  [TravellerAuthController::class, 'logout'])->name('logout');
});

// ---- Frontend Traveller Protected Pages ----
Route::middleware('traveller.auth')->group(function () {
    Route::get('/my-profile',  [TravellerController::class, 'frontendProfile'])->name('frontend.profile');
    Route::post('/my-profile', [TravellerController::class, 'frontendUpdateProfile'])->name('frontend.profile.update');
    Route::get('/my-bookings', [TravellerController::class, 'frontendMyBookings'])->name('frontend.my-bookings');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // User Management
        Route::resource('users', UserController::class);
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Module Access Management
        Route::get('module-access', [ModuleAccessController::class, 'index'])->name('module-access.index');
        Route::post('module-access/update', [ModuleAccessController::class, 'update'])->name('module-access.update');
        Route::post('module-access/{user}/bulk-update', [ModuleAccessController::class, 'bulkUpdate'])->name('module-access.bulk-update');

        // Car Management
        Route::resource('cars', CarController::class);
        Route::post('cars/{car}/assign-driver', [CarController::class, 'assignDriver'])->name('cars.assign-driver');

        // Driver Management
        Route::resource('drivers', DriverManagementController::class);
        Route::post('drivers/{driver}/approve', [DriverManagementController::class, 'approve'])->name('drivers.approve');
        Route::post('drivers/{driver}/reject', [DriverManagementController::class, 'reject'])->name('drivers.reject');

        // Booking Management
        Route::resource('bookings', BookingManagementController::class)->except(['create', 'store', 'edit', 'update']);
        Route::post('bookings/{booking}/confirm', [BookingManagementController::class, 'confirm'])->name('bookings.confirm');
        Route::post('bookings/{booking}/assign-driver', [BookingManagementController::class, 'assignDriver'])->name('bookings.assign-driver');
        Route::post('bookings/{booking}/cancel', [BookingManagementController::class, 'cancel'])->name('bookings.cancel');

        // Other modules with module-based access
        Route::middleware(['module:sliders'])->resource('sliders', SliderController::class);
        Route::middleware(['module:contact-infos'])->resource('contact-infos', ContactInfoController::class);
        Route::middleware(['module:contact-messages'])->resource('contact-messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
        Route::middleware(['module:pages'])->resource('pages', PageController::class);
        Route::middleware(['module:services'])->resource('services', ServiceController::class);
        Route::middleware(['module:site-settings'])->resource('site-settings', SiteSettingController::class)->only(['index', 'update']);
        Route::middleware(['module:social-links'])->resource('social-links', SocialLinkController::class);
        // Route::middleware(['module:teams'])->resource('teams', TeamController::class);

        Route::middleware(['module:about-us'])->resource('about-us', AboutusController::class)->parameters([
            'about-us' => 'aboutUs'
        ]);
    });

/*
|--------------------------------------------------------------------------
| Traveller Routes
|--------------------------------------------------------------------------
*/
// ---- Backend Traveller Routes (still use users table login) ----
Route::get('/search-cars', [TravellerController::class, 'searchCars'])->name('traveller.search-cars');
Route::middleware(['traveller.auth'])
    ->prefix('traveller')
    ->name('traveller.')
    ->group(function () {
        Route::get('/dashboard', [TravellerController::class, 'dashboard'])->name('dashboard');
        Route::get('/car/{carId}/book', [TravellerController::class, 'bookingForm'])->name('booking-form');
        Route::post('/booking/store', [TravellerController::class, 'storeBooking'])->name('booking.store');
        Route::get('/booking/{booking}/confirmation', [TravellerController::class, 'bookingConfirmation'])->name('booking.confirmation');
        Route::get('/my-bookings', [TravellerController::class, 'myBookings'])->name('bookings');
        Route::get('/booking/{booking}', [TravellerController::class, 'bookingDetail'])->name('booking.detail');
        Route::post('/booking/{booking}/cancel', [TravellerController::class, 'cancelBooking'])->name('booking.cancel');
        Route::post('/booking/{booking}/review', [TravellerController::class, 'submitReview'])->name('booking.review');
        Route::get('/booking/{booking}/track', [TravellerController::class, 'trackDriver'])->name('booking.track');
        Route::get('/booking/{booking}/driver-location', [TravellerController::class, 'getDriverLocation'])->name('booking.driver-location');
        Route::get('/profile', [TravellerController::class, 'profile'])->name('profile');
        Route::post('/profile', [TravellerController::class, 'updateProfile'])->name('profile.update');
        Route::get('/notifications', [TravellerController::class, 'notifications'])->name('notifications');
    });

/*
|--------------------------------------------------------------------------
| Driver Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:driver'])
    ->prefix('driver')
    ->name('driver.')
    ->group(function () {

        Route::get('/dashboard', [DriverController::class, 'dashboard'])->name('dashboard');
        Route::get('/my-bookings', [DriverController::class, 'myBookings'])->name('bookings');
        Route::get('/booking/{booking}', [DriverController::class, 'bookingDetail'])->name('booking.detail');
        Route::post('/booking/{booking}/accept', [DriverController::class, 'acceptBooking'])->name('booking.accept');
        Route::post('/booking/{booking}/reject', [DriverController::class, 'rejectBooking'])->name('booking.reject');
        Route::post('/booking/{booking}/start', [DriverController::class, 'startTrip'])->name('booking.start');
        Route::post('/booking/{booking}/end', [DriverController::class, 'endTrip'])->name('booking.end');
        Route::get('/profile', [DriverController::class, 'profile'])->name('profile');
        Route::post('/profile', [DriverController::class, 'updateProfile'])->name('profile.update');
        Route::post('/location', [DriverController::class, 'updateLocation'])->name('location.update');
        Route::post('/go-offline', [DriverController::class, 'goOffline'])->name('go-offline');
        Route::get('/trip-history', [DriverController::class, 'tripHistory'])->name('trip-history');
        Route::get('/notifications', [DriverController::class, 'notifications'])->name('notifications');
    });

/*
|--------------------------------------------------------------------------
| Profile Routes (All Auth Users)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
