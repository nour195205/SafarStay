<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PricingController as AdminPricingController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TourController;
use Illuminate\Support\Facades\Route;

// Locale switcher
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Public Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{hotel:slug}', [HotelController::class, 'show'])->name('hotels.show');
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{tour:slug}', [TourController::class, 'show'])->name('tours.show');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Customer Area
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::post('/hotels/{hotel}/rooms/{room}/book', [BookingController::class, 'storeHotelBooking'])->name('hotels.rooms.book');
    Route::post('/tours/{tour}/book', [BookingController::class, 'storeTourBooking'])->name('tours.book');

    Route::get('/bookings/{booking}/checkout', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::post('/bookings/{booking}/pay', [PaymentController::class, 'process'])->name('payments.process');
});

// Admin Dashboard & Management
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('hotels', AdminHotelController::class)->except(['show']);
    Route::delete('hotel-images/{image}', [AdminHotelController::class, 'destroyImage'])->name('hotel-images.destroy');

    Route::resource('rooms', AdminRoomController::class)->except(['show']);

    Route::resource('tours', AdminTourController::class)->except(['show']);
    Route::post('tours/{tour}/schedules', [AdminTourController::class, 'storeSchedule'])->name('tours.schedules.store');
    Route::delete('tour-schedules/{schedule}', [AdminTourController::class, 'destroySchedule'])->name('tours.schedules.destroy');

    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::patch('payments/{payment}/status', [AdminPaymentController::class, 'updateStatus'])->name('payments.status');

    Route::get('pricing', [AdminPricingController::class, 'index'])->name('pricing.index');
    Route::patch('pricing/rooms/{room}', [AdminPricingController::class, 'updateRoomPrice'])->name('pricing.rooms.update');
    Route::patch('pricing/tours/{tour}', [AdminPricingController::class, 'updateTourPrice'])->name('pricing.tours.update');
    Route::patch('pricing/schedules/{schedule}', [AdminPricingController::class, 'updateSchedulePrice'])->name('pricing.schedules.update');

    Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::patch('customers/{customer}/toggle', [AdminCustomerController::class, 'toggleStatus'])->name('customers.toggle');
});
