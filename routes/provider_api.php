<?php

use App\Http\Controllers\Api\Provider\ProviderProfileController;
use App\Http\Controllers\Api\Provider\ServiceSearchController;
use App\Http\Controllers\Api\Provider\SlotController;
use App\Http\Controllers\Api\Provider\BookingsController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

// Provider specific routes
Route::group([
    'middleware' => ['jwt', 'role:P']
], function ($router) {

    // Public provider profile view
    Route::get('/profile/{id}', [ProviderProfileController::class, 'show']);
    Route::post('/profile', [ProviderProfileController::class, 'store']);
    
    
    // Provider utilities
    Route::get('/services', [ProviderProfileController::class, 'getServicesWithCategories']);
    Route::get('/dashboard', [ProviderProfileController::class, 'getDashboard']);
    
    // Booking management routes
    Route::get('/bookings', [BookingsController::class, 'index']);
    Route::get('/bookings/statistics', [BookingsController::class, 'statistics']);
    Route::get('/bookings/{id}', [BookingsController::class, 'show']);
    Route::put('/bookings/{id}/confirm', [BookingsController::class, 'confirm']);
    Route::put('/bookings/{id}/cancel', [BookingsController::class, 'cancel']);
    Route::put('/bookings/{id}/complete', [BookingsController::class, 'complete']);
    
    // Slots CRUD routes
    Route::get('/slots', [SlotController::class, 'index']);
    Route::post('/slots', [SlotController::class, 'store']);
    Route::post('/slots/bulk', [SlotController::class, 'bulkCreate']);
    Route::get('/slots/{id}', [SlotController::class, 'show']);
    Route::put('/slots/{id}', [SlotController::class, 'update']);
    Route::delete('/slots/{id}', [SlotController::class, 'destroy']);
    

});
