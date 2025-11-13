<?php

use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\CommissionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KosManagementController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Owner\BookingController as OwnerBookingController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\KosController as OwnerKosController;
use App\Http\Controllers\Owner\PaymentController as OwnerPaymentController;
use App\Http\Controllers\Owner\ReviewController as OwnerReviewController;
use App\Http\Controllers\PublicSearchController;
use App\Http\Controllers\Shared\KosDetailController;
use App\Http\Controllers\Shared\ProfileController;
use App\Http\Controllers\Tenant\BookingController as TenantBookingController;
use App\Http\Controllers\Tenant\DashboardController as TenantDashboardController;
use App\Http\Controllers\Tenant\PaymentController as TenantPaymentController;
use App\Http\Controllers\Tenant\ReviewController as TenantReviewController;
use App\Http\Controllers\Tenant\SearchController as TenantSearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');

// Public Kos Search & Details
Route::get('/cari-kos', [PublicSearchController::class, 'search'])->name('public.search');
Route::get('/kos/{kos}', [PublicSearchController::class, 'show'])->name('public.kos.detail');
Route::get('/kota/{city}', [PublicSearchController::class, 'byCity'])->name('public.kos.by-city');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Authenticated Routes - Shared
Route::middleware('auth')->group(function () {
    // Profile Routes (accessible by all roles)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/verify', [UserManagementController::class, 'verify'])->name('users.verify');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    // Kos Management
    Route::get('/kos', [KosManagementController::class, 'index'])->name('kos.index');
    Route::get('/kos/{kos}', [KosManagementController::class, 'show'])->name('kos.show');
    Route::post('/kos/{kos}/verify', [KosManagementController::class, 'verify'])->name('kos.verify');
    Route::post('/kos/{kos}/unverify', [KosManagementController::class, 'unverify'])->name('kos.unverify');
    Route::delete('/kos/{kos}', [KosManagementController::class, 'destroy'])->name('kos.destroy');

    // Booking Management
    Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingManagementController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}/status', [BookingManagementController::class, 'updateStatus'])->name('bookings.update-status');
    Route::put('/payments/{payment}/update', [BookingManagementController::class, 'updatePayment'])->name('payments.update');

    // Commission Management
    Route::get('/commissions', [CommissionController::class, 'index'])->name('commissions.index');
    Route::get('/commissions/history', [CommissionController::class, 'history'])->name('commissions.history');
    Route::post('/commissions/{commission}/pay', [CommissionController::class, 'markAsPaid'])->name('commissions.mark-paid');
    Route::post('/commissions/mark-multiple-paid', [CommissionController::class, 'markMultipleAsPaid'])->name('commissions.mark-multiple-paid');

    // System Settings
    Route::get('/settings', [SystemSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SystemSettingController::class, 'update'])->name('settings.update');
});

// Owner Routes
Route::prefix('owner')->name('owner.')->middleware(['auth', 'owner'])->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

    // Kos Management
    Route::get('/kos', [OwnerKosController::class, 'index'])->name('kos.index');
    Route::get('/kos/create', [OwnerKosController::class, 'create'])->name('kos.create');
    Route::post('/kos', [OwnerKosController::class, 'store'])->name('kos.store');
    Route::get('/kos/{kos}', [OwnerKosController::class, 'show'])->name('kos.show');
    Route::get('/kos/{kos}/edit', [OwnerKosController::class, 'edit'])->name('kos.edit');
    Route::put('/kos/{kos}', [OwnerKosController::class, 'update'])->name('kos.update');
    Route::delete('/kos/{kos}', [OwnerKosController::class, 'destroy'])->name('kos.destroy');

    // Booking Management
    Route::get('/bookings', [OwnerBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [OwnerBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/confirm', [OwnerBookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/cancel', [OwnerBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/active', [OwnerBookingController::class, 'markAsActive'])->name('bookings.mark-active');
    Route::post('/bookings/{booking}/complete', [OwnerBookingController::class, 'markAsCompleted'])->name('bookings.mark-completed');

    // Payments
    Route::get('/payments', [OwnerPaymentController::class, 'index'])->name('payments.index');

    // Reviews
    Route::get('/reviews', [OwnerReviewController::class, 'index'])->name('reviews.index');
});

// Tenant Routes
Route::prefix('tenant')->name('tenant.')->middleware(['auth', 'tenant'])->group(function () {
    Route::get('/dashboard', [TenantDashboardController::class, 'index'])->name('dashboard');

    // Kos Search (tenant specific with booking capability)
    Route::get('/search', [TenantSearchController::class, 'index'])->name('search.index');

    // Booking Management
    Route::get('/bookings', [TenantBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create/{kos}', [TenantBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/{kos}', [TenantBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [TenantBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [TenantBookingController::class, 'cancel'])->name('bookings.cancel');

    // Payment Management
    Route::get('/payments', [TenantPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create/{booking}', [TenantPaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments/{booking}', [TenantPaymentController::class, 'store'])->name('payments.store');

    // Reviews
    Route::get('/reviews', [TenantReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/create/{booking}', [TenantReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews/{booking}', [TenantReviewController::class, 'store'])->name('reviews.store');
});

// Shared Kos Detail Route (accessible by all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/shared/kos/{kos}', [KosDetailController::class, 'show'])->name('shared.kos.detail');
});