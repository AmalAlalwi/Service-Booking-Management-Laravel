<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SharedController;
use App\Http\Controllers\Api\User\BookingController;
use App\Http\Controllers\Api\ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes (no authentication required)
Route::group([], function () {
    // Service Search and Autocomplete routes
    Route::get('/categories', [SharedController::class, 'getCategories']);
    Route::get('/services/search', [SharedController::class, 'searchServicesByCategoryAutocomplete']);
    Route::get('/services/category/{categoryId}', [SharedController::class, 'getServicesByCategory']);
    Route::get('/services/{serviceId}/details', [SharedController::class, 'getServiceDetails']);
    
    // Services with providers and slots routes
    Route::get('/services/with-providers', [SharedController::class, 'getAllServicesWithProviders']);
    Route::get('/services/{serviceId}/with-providers', [SharedController::class, 'getServiceWithProviders']);
    Route::get('/services/category/{categoryId}/with-providers', [SharedController::class, 'getServicesByCategoryWithProviders']);
    Route::get('/providers', [SharedController::class, 'getAllProvidersWithSlots']);
    Route::get('/providers/{providerProfileId}/slots', [SharedController::class, 'getProviderSlots']);

    // Location routes for cascading dropdown
    Route::get('/governorates', [SharedController::class, 'getGovernorates']);
    Route::get('/governorates/{governorateId}/cities', [SharedController::class, 'getCitiesByGovernorate']);
    Route::get('/cities/{cityId}/areas', [SharedController::class, 'getAreasByCity']);
});

// Unified profile routes for both users and providers
Route::middleware('auth:api')->group(function () {        
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/image', [ProfileController::class, 'updateProfileImage']);
    Route::put('/profile/password', [ProfileController::class, 'changePassword']);
    Route::put('/profile/deactivate', [ProfileController::class, 'deactivateAccount']);
    Route::delete('/profile', [ProfileController::class, 'deleteAccount']);

    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::put('/bookings/{bookingId}', [BookingController::class, 'update']);
    Route::delete('/bookings/{bookingId}', [BookingController::class, 'destroy']);
});