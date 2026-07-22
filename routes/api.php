<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth APIs
    Route::post('/login', [ApiController::class, 'login']);
    Route::post('/register', [ApiController::class, 'register']);

    // Public / Shared APIs
    Route::get('/rooms', [ApiController::class, 'getRooms']);
    Route::get('/rooms/{id}', [ApiController::class, 'getRoomDetails']);
    Route::get('/properties', [ApiController::class, 'getProperties']);
    Route::get('/subscriptions', [ApiController::class, 'getSubscriptions']);

    // Authenticated / User APIs
    Route::get('/bookings', [ApiController::class, 'getBookings']);
    Route::post('/bookings', [ApiController::class, 'createBooking']);
    Route::get('/bills', [ApiController::class, 'getBills']);
    Route::get('/payments', [ApiController::class, 'getPayments']);
    Route::get('/complaints', [ApiController::class, 'getComplaints']);
    Route::post('/complaints', [ApiController::class, 'createComplaint']);
    Route::get('/notifications', [ApiController::class, 'getNotifications']);
    Route::get('/reports', [ApiController::class, 'getReports']);
});
