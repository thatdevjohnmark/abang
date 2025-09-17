<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OptimizedDriverController;
use App\Http\Controllers\Api\OptimizedReservationController;
use App\Http\Controllers\Api\RideHistoryController;
use App\Http\Controllers\Api\RouteController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VehicleController;
// use App\Http\Controllers\Api\ReservationController; // Removed - using OptimizedReservationController
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Health check routes (public)
Route::get('/health', [HealthController::class, 'health']);
Route::get('/status', [HealthController::class, 'status']);
Route::get('/ping', [HealthController::class, 'ping']);
Route::get('/info', [HealthController::class, 'info']);

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Driver routes (optimized)
    Route::prefix('drivers')->group(function () {
        Route::get('/', [OptimizedDriverController::class, 'index']);
        Route::get('/nearby', [OptimizedDriverController::class, 'nearby']);
        Route::get('/locations', [OptimizedDriverController::class, 'locations']);
        Route::get('/statistics', [OptimizedDriverController::class, 'statistics']);
        Route::get('/{id}', [OptimizedDriverController::class, 'show']);
        Route::post('/location', [OptimizedDriverController::class, 'updateLocation']);
        Route::post('/clear-cache', [OptimizedDriverController::class, 'clearCache']);
    });

    // Reservation routes (optimized)
    Route::prefix('reservations')->group(function () {
        Route::get('/', [OptimizedReservationController::class, 'index']);
        Route::post('/', [OptimizedReservationController::class, 'store']);
        Route::get('/user', [OptimizedReservationController::class, 'userReservations']);
        Route::get('/statistics', [OptimizedReservationController::class, 'statistics']);
        Route::get('/{id}', [OptimizedReservationController::class, 'show']);
        Route::put('/{id}/status', [OptimizedReservationController::class, 'updateStatus']);
        Route::post('/{id}/cancel', [OptimizedReservationController::class, 'cancel']);
    });

    // Route routes
    Route::prefix('routes')->group(function () {
        Route::get('/', [RouteController::class, 'index']);
        Route::post('/', [RouteController::class, 'store']);
        Route::get('/{id}', [RouteController::class, 'show']);
        Route::put('/{id}', [RouteController::class, 'update']);
        Route::delete('/{id}', [RouteController::class, 'destroy']);
    });

    // User Profile Management
    Route::prefix('profile')->group(function () {
        Route::get('/', [UserController::class, 'getProfile']);
        Route::put('/', [UserController::class, 'updateProfile']);
        Route::put('/password', [UserController::class, 'updatePassword']);
        Route::put('/avatar', [UserController::class, 'updateAvatar']);
        Route::delete('/', [UserController::class, 'deleteAccount']);
        Route::post('/location', [UserController::class, 'updateLocation']);
    });

    // Location Management
    Route::prefix('locations')->group(function () {
        Route::get('/', [LocationController::class, 'index']);
        Route::get('/nearby', [LocationController::class, 'nearby']);
        Route::get('/{id}', [LocationController::class, 'show']);
    });

    // User Saved Locations
    Route::prefix('location')->group(function () {
        Route::post('/save', [LocationController::class, 'saveLocation']);
        Route::get('/saved', [LocationController::class, 'getSavedLocations']);
        Route::put('/saved/{id}', [LocationController::class, 'updateSavedLocation']);
        Route::delete('/saved/{id}', [LocationController::class, 'deleteSavedLocation']);
    });

    // Vehicle Management (for operators)
    Route::prefix('vehicles')->group(function () {
        Route::get('/', [VehicleController::class, 'index']);
        Route::post('/', [VehicleController::class, 'store']);
        Route::get('/available', [VehicleController::class, 'getAvailable']);
        Route::get('/status/{status}', [VehicleController::class, 'getByStatus']);
        Route::get('/{id}', [VehicleController::class, 'show']);
        Route::put('/{id}', [VehicleController::class, 'update']);
        Route::delete('/{id}', [VehicleController::class, 'destroy']);
    });

    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('/unread', [NotificationController::class, 'getUnread']);
        Route::get('/unread-count', [NotificationController::class, 'getUnreadCount']);
        Route::get('/{id}', [NotificationController::class, 'show']);
        Route::put('/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::put('/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::delete('/{id}', [NotificationController::class, 'destroy']);
        Route::delete('/', [NotificationController::class, 'clearAll']);
    });

    // Ride History & Tracking
    Route::prefix('ride-history')->group(function () {
        Route::get('/', [RideHistoryController::class, 'index']);
        Route::get('/statistics', [RideHistoryController::class, 'getStatistics']);
        Route::get('/date-range', [RideHistoryController::class, 'getByDateRange']);
        Route::get('/{id}', [RideHistoryController::class, 'show']);
    });

    // Ride Tracking
    Route::prefix('ride-tracking')->group(function () {
        Route::get('/{reservation_id}', [RideHistoryController::class, 'getTracking']);
        Route::post('/', [RideHistoryController::class, 'createTrackingPoint']);
    });

    // Legacy routes (for backward compatibility)
    Route::prefix('v1')->group(function () {
        Route::get('/drivers', [DriverController::class, 'index']);
        Route::get('/drivers/{id}', [DriverController::class, 'show']);
        Route::post('/drivers', [DriverController::class, 'store']);
        Route::put('/drivers/{id}', [DriverController::class, 'update']);
        Route::delete('/drivers/{id}', [DriverController::class, 'destroy']);
        
        Route::get('/reservations', [OptimizedReservationController::class, 'index']);
        Route::post('/reservations', [OptimizedReservationController::class, 'store']);
        Route::get('/reservations/{id}', [OptimizedReservationController::class, 'show']);
        Route::put('/reservations/{id}', [OptimizedReservationController::class, 'update']);
        Route::delete('/reservations/{id}', [OptimizedReservationController::class, 'destroy']);
    });
});