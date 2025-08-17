<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RouteController;
use App\Http\Controllers\Api\DriverController;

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
Route::prefix('v1')->group(function () {

    // Authentication routes
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);

    // Test route to check if API is working
    Route::get('/test', function () {
        return response()->json([
            'message' => 'API is working!',
            'users_count' => \App\Models\User::count(),
            'passengers_count' => \App\Models\User::where('user_type', 'passenger')->count(),
            'drivers_count' => \App\Models\User::where('user_type', 'driver')->count(),
        ]);
    });

    // Drivers routes (public)
    Route::get('/drivers', [DriverController::class, 'index']);
    Route::get('/drivers/all', [DriverController::class, 'all']); // Debug endpoint
    Route::get('/drivers/{id}', [DriverController::class, 'show']);
    Route::get('/drivers/nearby', [DriverController::class, 'nearby']);
    Route::get('/drivers/locations', [DriverController::class, 'locations']);

    // Public data routes
    Route::get('/routes', [RouteController::class, 'index']);
    Route::get('/routes/{id}', [RouteController::class, 'show']);
});

// Protected routes (authentication required)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);

    // Driver-specific routes (only for authenticated drivers)
    Route::post('/driver/location', [DriverController::class, 'updateLocation']);
});

// API Documentation route
Route::get('/', function () {
    return response()->json([
        'message' => 'ABANG Transportation API',
        'version' => '1.0.0',
        'endpoints' => [
            'authentication' => [
                'POST /api/v1/login' => 'User login',
                'POST /api/v1/register' => 'User registration',
                'POST /api/v1/logout' => 'User logout (requires auth)'
            ],
            'drivers' => [
                'GET /api/v1/drivers' => 'Get all active drivers',
                'GET /api/v1/drivers/{id}' => 'Get specific driver details',
                'GET /api/v1/drivers/nearby' => 'Get drivers near location (requires lat/lng)',
                'GET /api/v1/drivers/locations' => 'Get real-time driver locations',
                'POST /api/v1/driver/location' => 'Update driver location (requires auth)'
            ],
            'routes' => [
                'GET /api/v1/routes' => 'Get all routes',
                'GET /api/v1/routes/{id}' => 'Get specific route details'
            ],
            'testing' => [
                'GET /api/v1/test' => 'Test API connectivity and user counts'
            ]
        ],
        'query_parameters' => [
            'drivers' => [
                'available=true' => 'Filter by available drivers only',
                'vehicle_type=modern_jeepney' => 'Filter by vehicle type'
            ],
            'drivers/nearby' => [
                'latitude' => 'Required: Latitude coordinate',
                'longitude' => 'Required: Longitude coordinate',
                'radius' => 'Optional: Search radius in km (default: 5)'
            ]
        ]
    ]);
});