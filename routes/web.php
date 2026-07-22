<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TenantDashboardController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/search-rooms', [PublicController::class, 'searchRooms'])->name('rooms.search');
Route::get('/rooms/{id}', [PublicController::class, 'roomDetails'])->name('rooms.details');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/features', [PublicController::class, 'features'])->name('public.features');
Route::get('/pricing', [PublicController::class, 'pricing'])->name('public.pricing');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('public.contact.submit');
Route::get('/faqs', [PublicController::class, 'faqs'])->name('public.faqs');
Route::get('/blogs', [PublicController::class, 'blogs'])->name('public.blogs');
Route::get('/blogs/{slug}', [PublicController::class, 'blogDetail'])->name('public.blogs.show');
Route::get('/privacy-policy', [PublicController::class, 'privacy'])->name('public.privacy');
Route::get('/terms-of-service', [PublicController::class, 'terms'])->name('public.terms');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/otp-login', [AuthController::class, 'otpLogin'])->name('otp.login');
    Route::get('/auth/google', [AuthController::class, 'googleLogin'])->name('google.login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Room Owner Routes
Route::middleware(['auth'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'dashboard'])->name('dashboard');

    // Properties
    Route::get('/properties', [OwnerDashboardController::class, 'propertiesIndex'])->name('properties.index');
    Route::get('/properties/create', [OwnerDashboardController::class, 'propertyCreate'])->name('properties.create');
    Route::post('/properties', [OwnerDashboardController::class, 'propertyStore'])->name('properties.store');
    Route::get('/properties/{id}/edit', [OwnerDashboardController::class, 'propertyEdit'])->name('properties.edit');
    Route::put('/properties/{id}', [OwnerDashboardController::class, 'propertyUpdate'])->name('properties.update');
    Route::delete('/properties/{id}', [OwnerDashboardController::class, 'propertyDestroy'])->name('properties.destroy');

    // Rooms
    Route::get('/rooms', [OwnerDashboardController::class, 'roomsIndex'])->name('rooms.index');
    Route::get('/rooms/create', [OwnerDashboardController::class, 'roomCreate'])->name('rooms.create');
    Route::post('/rooms', [OwnerDashboardController::class, 'roomStore'])->name('rooms.store');
    Route::get('/rooms/{id}/edit', [OwnerDashboardController::class, 'roomEdit'])->name('rooms.edit');
    Route::put('/rooms/{id}', [OwnerDashboardController::class, 'roomUpdate'])->name('rooms.update');
    Route::delete('/rooms/{id}', [OwnerDashboardController::class, 'roomDestroy'])->name('rooms.destroy');

    // Tenants
    Route::get('/tenants', [OwnerDashboardController::class, 'tenantsIndex'])->name('tenants.index');
    Route::post('/tenants/{id}/remind', [OwnerDashboardController::class, 'sendTenantReminder'])->name('tenants.remind');

    // Bookings
    Route::get('/bookings', [OwnerDashboardController::class, 'bookingsIndex'])->name('bookings.index');
    Route::post('/bookings/{id}/status', [OwnerDashboardController::class, 'updateBookingStatus'])->name('bookings.updateStatus');

    // Complaints
    Route::get('/complaints', [OwnerDashboardController::class, 'complaintsIndex'])->name('complaints.index');
    Route::post('/complaints/{id}/status', [OwnerDashboardController::class, 'updateComplaintStatus'])->name('complaints.updateStatus');

    // Bills & Payments
    Route::get('/bills', [OwnerDashboardController::class, 'billsIndex'])->name('bills.index');
    Route::post('/bills', [OwnerDashboardController::class, 'billStore'])->name('bills.store');

    // Profile Management
    Route::get('/profile', [OwnerDashboardController::class, 'profileEdit'])->name('profile');
    Route::put('/profile', [OwnerDashboardController::class, 'profileUpdate'])->name('profile.update');
    Route::get('/bills/{id}/pdf', [OwnerDashboardController::class, 'downloadInvoice'])->name('bills.pdf');

    // Subscription
    Route::get('/subscription', [OwnerDashboardController::class, 'subscription'])->name('subscription');
    Route::post('/subscription/upgrade', [OwnerDashboardController::class, 'upgradeSubscription'])->name('subscription.upgrade');
});

// Tenant Routes
Route::middleware(['auth'])->prefix('tenant')->name('tenant.')->group(function () {
    Route::get('/dashboard', [TenantDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/bills', [TenantDashboardController::class, 'bills'])->name('bills');
    Route::post('/bills/{id}/pay', [TenantDashboardController::class, 'payBill'])->name('bills.pay');
    Route::get('/complaints', [TenantDashboardController::class, 'complaints'])->name('complaints');
    Route::post('/complaints', [TenantDashboardController::class, 'storeComplaint'])->name('complaints.store');
    Route::get('/favorites', [TenantDashboardController::class, 'favorites'])->name('favorites');
    Route::post('/favorites/toggle/{roomId}', [TenantDashboardController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::post('/book-room/{roomId}', [TenantDashboardController::class, 'bookRoom'])->name('bookRoom');
    
    // Profile Management
    Route::get('/profile', [TenantDashboardController::class, 'profileEdit'])->name('profile');
    Route::put('/profile', [TenantDashboardController::class, 'profileUpdate'])->name('profile.update');
});

// Super Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/owners', [AdminDashboardController::class, 'owners'])->name('owners');
    Route::get('/tenants', [AdminDashboardController::class, 'tenants'])->name('tenants');
    Route::get('/rooms', [AdminDashboardController::class, 'rooms'])->name('rooms');
    Route::get('/subscriptions', [AdminDashboardController::class, 'subscriptions'])->name('subscriptions');
    Route::post('/subscriptions/plan', [AdminDashboardController::class, 'createPlan'])->name('subscriptions.plan.store');
    Route::put('/subscriptions/plan/{id}', [AdminDashboardController::class, 'updatePlan'])->name('subscriptions.plan.update');
    Route::delete('/subscriptions/plan/{id}', [AdminDashboardController::class, 'destroyPlan'])->name('subscriptions.plan.destroy');
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::get('/cms', [AdminDashboardController::class, 'cms'])->name('cms');
    Route::get('/profile', [AdminDashboardController::class, 'profileEdit'])->name('profile');
    Route::put('/profile', [AdminDashboardController::class, 'profileUpdate'])->name('profile.update');
});
