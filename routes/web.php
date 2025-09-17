<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\DriverStatusController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Superadmin\OperatorsController;
use App\Http\Controllers\Operator\DriversController as OperatorDriversController;
use App\Http\Controllers\Operator\VehiclesController as OperatorVehiclesController;
use App\Http\Controllers\Auth\LoginController;

// Show login form
Route::get('/login', fn () => view('auth.login'))->name('login');

// Handle login POST
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// Logout route
Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// Dynamic Profile Management
Route::middleware('auth:web')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Dialog Demo (for testing)
Route::get('/dialog-demo', function (Request $request) {
    // Test global dialog system
    if ($request->has('test')) {
        $testType = $request->get('test');
        switch ($testType) {
            case 'success':
                return redirect()->route('dialog.demo')->with('success', 'This is a test success message from the global system!');
            case 'error':
                return redirect()->route('dialog.demo')->with('error', 'This is a test error message from the global system!');
            case 'warning':
                return redirect()->route('dialog.demo')->with('warning', 'This is a test warning message from the global system!');
            case 'info':
                return redirect()->route('dialog.demo')->with('info', 'This is a test info message from the global system!');
            case 'dialog':
                return redirect()->route('dialog.demo')->with('dialog', [
                    'type' => 'success',
                    'title' => 'Custom Dialog Test',
                    'message' => 'This is a test of the custom dialog system with auto-close!',
                    'autoClose' => true,
                    'autoCloseDelay' => 3000
                ]);
        }
    }
    
    return view('shared.components.dialog-demo');
})->name('dialog.demo');

// Superadmin dashboard (protected)
Route::get('/superadmin/dashboard', [\App\Http\Controllers\UsersController::class, 'activeDriversCount'])->middleware('auth:web')->name('superadmin.dashboard');

// Superadmin profile edit & update
Route::get('/superadmin/profile/edit', [AdminController::class, 'editProfile'])->middleware('auth:web')->name('superadmin.profile.edit');
Route::post('/superadmin/profile/update', [AdminController::class, 'updateProfile'])->middleware('auth:web')->name('superadmin.profile.update');

// Operator dashboard (protected)
Route::get('/operator/dashboard', [App\Http\Controllers\Operator\OperatorDashboardController::class, 'index'])->middleware(['auth:web', 'operator'])->name('operator.dashboard');

// Operator dashboard AJAX endpoints
Route::prefix('operator/dashboard')->name('operator.dashboard.')->middleware(['auth:web', 'operator'])->group(function () {
    Route::get('/data', [App\Http\Controllers\Operator\OperatorDashboardController::class, 'getDashboardData'])->name('data');
    Route::get('/performance', [App\Http\Controllers\Operator\OperatorDashboardController::class, 'getPerformanceMetrics'])->name('performance');
});

// Operator: My Drivers page (protected)
Route::get('/operator/drivers', [OperatorDriversController::class, 'index'])->middleware(['auth:web', 'operator'])->name('operator.drivers');

// Operator: My Vehicles page (protected)
Route::get('/operator/vehicles', [OperatorVehiclesController::class, 'index'])->middleware(['auth:web', 'operator'])->name('operator.vehicles');
Route::get('/operator/vehicles/create', [OperatorVehiclesController::class, 'create'])->middleware(['auth:web', 'operator'])->name('operator.vehicles.create');
Route::post('/operator/vehicles', [OperatorVehiclesController::class, 'store'])->middleware(['auth:web', 'operator'])->name('operator.vehicles.store');
Route::get('/operator/vehicles/{id}', [OperatorVehiclesController::class, 'show'])->middleware(['auth:web', 'operator'])->name('operator.vehicles.show');
Route::get('/operator/vehicles/{id}/edit', [OperatorVehiclesController::class, 'edit'])->middleware(['auth:web', 'operator'])->name('operator.vehicles.edit');
Route::put('/operator/vehicles/{id}', [OperatorVehiclesController::class, 'update'])->middleware(['auth:web', 'operator'])->name('operator.vehicles.update');
Route::delete('/operator/vehicles/{id}', [OperatorVehiclesController::class, 'destroy'])->middleware(['auth:web', 'operator'])->name('operator.vehicles.destroy');

// Operator: Driver Management Routes
Route::get('/operator/drivers/create', [OperatorDriversController::class, 'create'])->middleware(['auth:web', 'operator'])->name('operator.drivers.create');
Route::post('/operator/drivers', [OperatorDriversController::class, 'store'])->middleware(['auth:web', 'operator'])->name('operator.drivers.store');
Route::get('/operator/drivers/{id}', [OperatorDriversController::class, 'show'])->middleware(['auth:web', 'operator'])->name('operator.drivers.show');
Route::get('/operator/drivers/{id}/edit', [OperatorDriversController::class, 'edit'])->middleware(['auth:web', 'operator'])->name('operator.drivers.edit');
Route::put('/operator/drivers/{id}', [OperatorDriversController::class, 'update'])->middleware(['auth:web', 'operator'])->name('operator.drivers.update');
Route::delete('/operator/drivers/{id}', [OperatorDriversController::class, 'destroy'])->middleware(['auth:web', 'operator'])->name('operator.drivers.destroy');

//report management

Route::get('/superadmin/reports', [App\Http\Controllers\AdminController::class, 'getReports'])
    ->name('superadmin.reports');

// Report Generation
Route::prefix('superadmin/reports')->name('superadmin.reports.')->group(function () {
    Route::get('/', [App\Http\Controllers\ReportController::class, 'index'])->name('index');
    Route::post('/generate', [App\Http\Controllers\ReportController::class, 'generate'])->name('generate');
    Route::get('/{report}', [App\Http\Controllers\ReportController::class, 'show'])->name('show');
    Route::get('/{report}/download', [App\Http\Controllers\ReportController::class, 'download'])->name('download');
});

// Activity Logs (Audit Trails)
Route::prefix('superadmin/activity-logs')->name('superadmin.activity-logs.')->group(function () {
    Route::get('/', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('index');
    Route::get('/admin-logs', [App\Http\Controllers\ActivityLogController::class, 'adminLogs'])->name('admin-logs');
    Route::get('/export', [App\Http\Controllers\ActivityLogController::class, 'export'])->name('export');
    Route::get('/export-admin-logs', [App\Http\Controllers\ActivityLogController::class, 'exportAdminLogs'])->name('export-admin-logs');
    Route::get('/{activity}', [App\Http\Controllers\ActivityLogController::class, 'show'])->name('show');
});

// System Performance (Superadmin only)
Route::prefix('superadmin/performance')->name('superadmin.performance.')->middleware('auth:web')->group(function () {
    Route::get('/', [App\Http\Controllers\PerformanceController::class, 'index'])->name('index');
    Route::get('/database', [App\Http\Controllers\PerformanceController::class, 'database'])->name('database');
    Route::get('/server', [App\Http\Controllers\PerformanceController::class, 'server'])->name('server');
    Route::get('/cache', [App\Http\Controllers\PerformanceController::class, 'cache'])->name('cache');
    Route::get('/logs', [App\Http\Controllers\PerformanceController::class, 'logs'])->name('logs');
    Route::post('/optimize', [App\Http\Controllers\PerformanceController::class, 'optimize'])->name('optimize');
    Route::get('/api/metrics', [App\Http\Controllers\PerformanceController::class, 'getMetrics'])->name('api.metrics');
    Route::get('/api/server-realtime', [App\Http\Controllers\PerformanceController::class, 'getServerRealtime'])->name('api.server-realtime');
});


// ========================================
// MANAGEMENT SYSTEM ROUTES
// ========================================

// Management: Users Drivers Management
Route::prefix('management/users/drivers')->name('management.users.drivers.')->middleware('auth:web')->group(function () {
    Route::get('/', [UsersController::class, 'getDrivers'])->name('index');
    Route::get('/create', [UsersController::class, 'createDriver'])->name('create');
    Route::post('/', [UsersController::class, 'storeDriver'])->name('store');
    Route::get('/{id}', [UsersController::class, 'showDriver'])->name('show');
    Route::get('/{id}/edit', [UsersController::class, 'editDriver'])->name('edit');
    Route::put('/{id}', [UsersController::class, 'updateDriver'])->name('update');
    Route::delete('/{id}', [UsersController::class, 'deleteDriver'])->name('destroy');
    Route::get('/{id}/details', [UsersController::class, 'getDriverDetails'])->name('details');
});

// Management: Users Operators Management
Route::prefix('management/users/operators')->name('management.users.operators.')->middleware('auth:web')->group(function () {
    Route::get('/', [OperatorsController::class, 'index'])->name('index');
    Route::get('/create', [OperatorsController::class, 'create'])->name('create');
    Route::post('/', [OperatorsController::class, 'store'])->name('store');
    Route::get('/{id}', [OperatorsController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [OperatorsController::class, 'edit'])->name('edit');
    Route::put('/{id}', [OperatorsController::class, 'update'])->name('update');
    Route::delete('/{id}', [OperatorsController::class, 'destroy'])->name('destroy');
});

// Legacy Superadmin routes for backward compatibility
Route::prefix('superadmin/drivers')->name('superadmin.drivers.')->middleware('auth:web')->group(function () {
    Route::get('/', [UsersController::class, 'getDrivers'])->name('index');
    Route::get('/create', [UsersController::class, 'createDriver'])->name('create');
    Route::post('/', [UsersController::class, 'storeDriver'])->name('store');
    Route::get('/{id}', [UsersController::class, 'showDriver'])->name('show');
    Route::get('/{id}/edit', [UsersController::class, 'editDriver'])->name('edit');
    Route::put('/{id}', [UsersController::class, 'updateDriver'])->name('update');
    Route::delete('/{id}', [UsersController::class, 'deleteDriver'])->name('destroy');
});

Route::prefix('superadmin/operators')->name('superadmin.operators.')->middleware('auth:web')->group(function () {
    Route::get('/', [OperatorsController::class, 'index'])->name('index');
    Route::get('/debug', [OperatorsController::class, 'debugOperators'])->name('debug');
    Route::get('/create', [OperatorsController::class, 'create'])->name('create');
    Route::post('/', [OperatorsController::class, 'store'])->name('store');
    Route::get('/{id}', [OperatorsController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [OperatorsController::class, 'edit'])->name('edit');
    Route::put('/{id}', [OperatorsController::class, 'update'])->name('update');
    Route::delete('/{id}', [OperatorsController::class, 'destroy'])->name('destroy');
});

// Management: Vehicles Management
Route::prefix('management/vehicles')->name('management.vehicles.')->middleware('auth:web')->group(function () {
    Route::get('/', [AdminController::class, 'superadminVehicles'])->name('index');
    Route::get('/create', [AdminController::class, 'createSuperadminVehicle'])->name('create');
    Route::post('/', [AdminController::class, 'storeSuperadminVehicle'])->name('store');
    Route::get('/{id}', [AdminController::class, 'showSuperadminVehicle'])->name('show');
    Route::get('/{id}/edit', [AdminController::class, 'editSuperadminVehicle'])->name('edit');
    Route::put('/{id}', [AdminController::class, 'updateSuperadminVehicle'])->name('update');
    Route::delete('/{id}', [AdminController::class, 'destroySuperadminVehicle'])->name('destroy');
    Route::get('/{id}/view', [AdminController::class, 'viewSuperadminVehicle'])->name('view');
});

// Management: Dispatch Routes Management
Route::prefix('management/dispatch-routes')->name('dispatch.routes.')->middleware('auth:web')->group(function () {
    Route::get('/', [RouteController::class, 'index'])->name('index');
    Route::get('/create', [RouteController::class, 'create'])->name('create');
    Route::post('/', [RouteController::class, 'store'])->name('store');
    Route::get('/{id}', [RouteController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [RouteController::class, 'edit'])->name('edit');
    Route::put('/{id}', [RouteController::class, 'update'])->name('update');
    Route::delete('/{id}', [RouteController::class, 'destroy'])->name('destroy');
});

// Management: Reports Management
Route::prefix('management/reports')->name('management.reports.')->middleware('auth:web')->group(function () {
    Route::get('/', [App\Http\Controllers\ReportController::class, 'index'])->name('index');
    Route::post('/generate', [App\Http\Controllers\ReportController::class, 'generate'])->name('generate');
    Route::get('/{report}', [App\Http\Controllers\ReportController::class, 'show'])->name('show');
    Route::get('/{report}/download', [App\Http\Controllers\ReportController::class, 'download'])->name('download');
    Route::delete('/{report}', [App\Http\Controllers\ReportController::class, 'destroy'])->name('destroy');
});

// Superadmin: Vehicles Management (Legacy)
Route::prefix('superadmin/vehicles')->name('superadmin.vehicles.')->middleware('auth:web')->group(function () {
    Route::get('/', [AdminController::class, 'superadminVehicles'])->name('index');
    Route::get('/create', [AdminController::class, 'createSuperadminVehicle'])->name('create');
    Route::post('/', [AdminController::class, 'storeSuperadminVehicle'])->name('store');
    Route::get('/{id}', [AdminController::class, 'showSuperadminVehicle'])->name('show');
    Route::get('/{id}/edit', [AdminController::class, 'editSuperadminVehicle'])->name('edit');
    Route::put('/{id}', [AdminController::class, 'updateSuperadminVehicle'])->name('update');
    Route::delete('/{id}', [AdminController::class, 'destroySuperadminVehicle'])->name('destroy');
    Route::get('/{id}/view', [AdminController::class, 'viewSuperadminVehicle'])->name('view');
});

// Legacy routes for backward compatibility
Route::get('/operators', [OperatorsController::class, 'index'])->middleware('auth:web')->name('operators.list');

// Superadmin: Advanced Vehicle Operations
Route::post('/superadmin/vehicles/bulk', [AdminController::class, 'bulkVehicleOperations'])->middleware('auth:web')->name('superadmin.vehicles.bulk');
Route::get('/superadmin/vehicles/export', [AdminController::class, 'exportVehicles'])->middleware('auth:web')->name('superadmin.vehicles.export');
Route::get('/superadmin/vehicles/analytics', [AdminController::class, 'vehicleAnalytics'])->middleware('auth:web')->name('superadmin.vehicles.analytics');

// Legacy routes for backward compatibility
Route::get('/drivers', [UsersController::class, 'getDrivers'])->middleware('auth:web')->name('drivers.list');
Route::get('/drivers/create', [UsersController::class, 'createDriver'])->middleware('auth:web')->name('drivers.create');
Route::post('/drivers', [UsersController::class, 'storeDriver'])->middleware('auth:web')->name('drivers.store');
Route::post('/drivers/{id}', [UsersController::class, 'updateDriver'])->middleware('auth:web')->name('drivers.update');
Route::delete('/drivers/{id}', [UsersController::class, 'deleteDriver'])->middleware('auth:web')->name('drivers.destroy');
Route::get('/drivers/{id}', [UsersController::class, 'showDriver'])->middleware('auth:web')->name('drivers.show');
Route::get('/drivers/{id}/details', [UsersController::class, 'getDriverDetails'])->middleware('auth:web')->name('drivers.details');
Route::get('/api/operators/{operatorId}/vehicles', [UsersController::class, 'getVehiclesForOperator'])->middleware('auth:web');


// Route Management Routes
Route::get('/routes', [RouteController::class, 'index'])->middleware('auth:web')->name('routes.index');
Route::get('/routes/create', [RouteController::class, 'create'])->middleware('auth:web')->name('routes.create');
Route::post('/routes', [RouteController::class, 'store'])->middleware('auth:web')->name('routes.store');
Route::get('/routes/{id}', [RouteController::class, 'show'])->middleware('auth:web')->name('routes.show');
Route::get('/routes/{id}/edit', [RouteController::class, 'edit'])->middleware('auth:web')->name('routes.edit');
Route::put('/routes/{id}', [RouteController::class, 'update'])->middleware('auth:web')->name('routes.update');
Route::delete('/routes/{id}', [RouteController::class, 'destroy'])->middleware('auth:web')->name('routes.destroy');

// Route AJAX endpoints
Route::get('/routes/{id}/data', [RouteController::class, 'getRouteData'])->middleware('auth:web')->name('routes.data');
Route::post('/routes/{id}/toggle-status', [RouteController::class, 'toggleStatus'])->middleware('auth:web')->name('routes.toggle-status');
Route::post('/routes/compute-between', [RouteController::class, 'computeBetween'])->middleware('auth:web')->name('routes.compute-between');
Route::post('/routes/reverse-geocode', [RouteController::class, 'reverseGeocodePublic'])->middleware('auth:web')->name('routes.reverse-geocode');
Route::post('/geocode/search', [RouteController::class, 'geocodeSearch'])->middleware('auth:web')->name('geocode.search');

// User Authentication Routes
Route::get('/user/login', [UserAuthController::class, 'showLoginForm'])->name('user.login');
Route::post('/user/login', [UserAuthController::class, 'login'])->name('user.login.post');
Route::post('/user/logout', [UserAuthController::class, 'logout'])->name('user.logout');

// User Dashboard Routes (Protected)
Route::middleware(['user'])->group(function () {
    Route::get('/user/driver/dashboard', [UserAuthController::class, 'driverDashboard'])->name('user.driver.dashboard');
    Route::get('/user/passenger/dashboard', [UserAuthController::class, 'passengerDashboard'])->name('user.passenger.dashboard');
    Route::get('/user/profile', [UserAuthController::class, 'profile'])->name('user.profile');
    Route::post('/user/profile/update', [UserAuthController::class, 'updateProfile'])->name('user.update-profile');
    Route::get('/user/change-password', [UserAuthController::class, 'showChangePassword'])->name('user.change-password');
    Route::post('/user/change-password', [UserAuthController::class, 'changePassword'])->name('user.change-password.post');
    
    // API Routes for passenger dashboard
    Route::post('/user/nearby-drivers', [UserAuthController::class, 'getNearbyDrivers'])->name('user.nearby-drivers');
    Route::get('/user/online-drivers', [UserAuthController::class, 'getOnlineDrivers'])->name('user.online-drivers');

    // Reservations
    Route::get('/user/reservations/create', [ReservationController::class, 'create'])->name('user.reservations.create');
    Route::post('/user/reservations', [ReservationController::class, 'store'])->name('user.reservations.store');

    // Driver status toggle + location update
    Route::post('/user/driver/status', [DriverStatusController::class, 'toggleOnline'])->name('user.driver.status');
});

// Default home route
Route::get('/', function () {
    $drivers = \App\Models\User::where('user_type', 'driver')
        ->where('status', 'active')
        ->with(['location', 'vehicles'])
        ->get();
    
    return view('welcome', compact('drivers'));
});

// API Test Page
Route::get('/api-test', function () {
    return view('auth.api-login');
})->name('api.test');

// Modal Test Page
Route::get('/test-modals', function () {
    return view('test-modals');
})->name('test.modals');

// Simple Modal Test Page
Route::get('/simple-modal-test', function () {
    return view('simple-modal-test');
})->name('simple.modal.test');

// Debug route for operator dashboard data
Route::get('/debug/operator-map-data', function () {
    $operator = auth('web')->user();
    
    if (!$operator || $operator->user_type !== 'operator') {
        return response()->json(['error' => 'Not an operator'], 403);
    }
    
    $mapDrivers = User::where('user_type', 'driver')
        ->whereHas('driverProfile', function($q) use ($operator) {
            $q->where('operator_id', $operator->id);
        })
        ->whereHas('location')
        ->with(['location', 'vehicles', 'driverProfile:user_id,operator_id,is_online,rating'])
        ->get();
    
    return response()->json([
        'operator_id' => $operator->id,
        'operator_name' => $operator->name,
        'drivers_count' => $mapDrivers->count(),
        'drivers' => $mapDrivers->map(function($driver) {
            return [
                'id' => $driver->id,
                'name' => $driver->name,
                'has_location' => $driver->location ? true : false,
                'location' => $driver->location ? [
                    'latitude' => $driver->location->latitude,
                    'longitude' => $driver->location->longitude
                ] : null,
                'operator_id' => $driver->driverProfile ? $driver->driverProfile->operator_id : null
            ];
        })
    ]);
})->middleware(['auth:web', 'operator'])->name('debug.operator.map.data');

// Debug route for operator dashboard stats
Route::get('/debug/operator-stats', function () {
    $operator = auth('web')->user();
    
    if (!$operator) {
        return response()->json(['error' => 'Not logged in'], 401);
    }
    
    if ($operator->user_type !== 'operator') {
        return response()->json([
            'error' => 'Not an operator',
            'current_user' => [
                'id' => $operator->id,
                'name' => $operator->name,
                'email' => $operator->email,
                'user_type' => $operator->user_type
            ]
        ], 403);
    }
    
    // Test the exact same query from the controller
    $stats = DB::table('users')
        ->join('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
        ->leftJoin('user_locations', 'users.id', '=', 'user_locations.user_id')
        ->where('users.user_type', 'driver')
        ->where('driver_profiles.operator_id', $operator->id)
        ->selectRaw('
            COUNT(*) as total_drivers,
            COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as active_drivers,
            COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as inactive_drivers,
            COALESCE(SUM(CASE WHEN user_locations.id IS NOT NULL THEN 1 ELSE 0 END), 0) as online_drivers
        ', ['active', 'inactive'])
        ->first();
    
    // Also check all operators and drivers
    $allOperators = User::where('user_type', 'operator')->get(['id', 'name', 'email']);
    $allDrivers = User::where('user_type', 'driver')->with('driverProfile:user_id,operator_id,is_online,rating')->get(['id', 'name', 'email']);
    
    return response()->json([
        'operator_id' => $operator->id,
        'operator_name' => $operator->name,
        'operator_email' => $operator->email,
        'stats' => $stats,
        'all_operators' => $allOperators,
        'all_drivers' => $allDrivers->map(function($driver) {
            return [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'operator_id' => $driver->driverProfile ? $driver->driverProfile->operator_id : null
            ];
        })
    ]);
})->middleware(['auth:web', 'operator'])->name('debug.operator.stats');

// Simple database check route (no auth required for testing)
Route::get('/debug/db-check', function () {
    try {
        // Check database connection
        $connection = DB::connection()->getPdo();
        
        // Count users by type
        $userCounts = DB::table('users')
            ->select('user_type', DB::raw('COUNT(*) as count'))
            ->groupBy('user_type')
            ->get();
        
        // Get all operators
        $operators = DB::table('users')
            ->where('user_type', 'operator')
            ->select('id', 'name', 'email')
            ->get();
            
        // Get all drivers
        $drivers = DB::table('users')
            ->where('user_type', 'driver')
            ->select('id', 'name', 'email')
            ->get();
            
        // Get driver profiles
        $profiles = DB::table('driver_profiles')
            ->select('user_id', 'operator_id', 'is_online', 'rating')
            ->get();
        
        return response()->json([
            'database_connected' => true,
            'user_counts' => $userCounts,
            'operators' => $operators,
            'drivers' => $drivers,
            'driver_profiles' => $profiles
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'database_connected' => false,
            'error' => $e->getMessage()
        ]);
    }
});

// Deep debug route to test the exact SQL query
Route::get('/debug/sql-test', function () {
    try {
        // Test with operator ID 5 (Jeepney Operator 1)
        $operatorId = 5;
        
        // First, let's see what drivers are assigned to this operator
        $assignedDrivers = DB::table('driver_profiles')
            ->where('operator_id', $operatorId)
            ->get();
            
        echo "<h3>Drivers assigned to operator $operatorId:</h3>";
        echo "<pre>" . json_encode($assignedDrivers, JSON_PRETTY_PRINT) . "</pre>";
        
        // Now let's test the exact query from the controller
        $query = DB::table('users')
            ->join('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
            ->leftJoin('user_locations', 'users.id', '=', 'user_locations.user_id')
            ->where('users.user_type', 'driver')
            ->where('driver_profiles.operator_id', $operatorId);
            
        echo "<h3>SQL Query:</h3>";
        echo "<pre>" . $query->toSql() . "</pre>";
        echo "<h3>Bindings:</h3>";
        echo "<pre>" . json_encode($query->getBindings()) . "</pre>";
        
        // Execute the stats query
        $stats = $query->selectRaw('
            COUNT(*) as total_drivers,
            COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as active_drivers,
            COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as inactive_drivers,
            COALESCE(SUM(CASE WHEN user_locations.id IS NOT NULL THEN 1 ELSE 0 END), 0) as online_drivers
        ', ['active', 'inactive'])
        ->first();
        
        echo "<h3>Stats Result:</h3>";
        echo "<pre>" . json_encode($stats, JSON_PRETTY_PRINT) . "</pre>";
        
        // Let's also check the raw data
        $rawData = DB::table('users')
            ->join('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
            ->leftJoin('user_locations', 'users.id', '=', 'user_locations.user_id')
            ->where('users.user_type', 'driver')
            ->where('driver_profiles.operator_id', $operatorId)
            ->select('users.id', 'users.name', 'users.status', 'driver_profiles.operator_id', 'driver_profiles.is_online', 'user_locations.id as location_id')
            ->get();
            
        echo "<h3>Raw Data:</h3>";
        echo "<pre>" . json_encode($rawData, JSON_PRETTY_PRINT) . "</pre>";
        
    } catch (\Exception $e) {
        echo "<h3>Error:</h3>";
        echo "<pre>" . $e->getMessage() . "</pre>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
});

// Operator Reports Routes
        Route::middleware(['auth:web', 'operator'])->prefix('operator')->name('operator.')->group(function () {
            Route::get('/reports', [App\Http\Controllers\Operator\OperatorReportsController::class, 'index'])->name('reports.index');
            Route::post('/reports/generate', [App\Http\Controllers\Operator\OperatorReportsController::class, 'generate'])->name('reports.generate');
            Route::get('/reports/{report}', [App\Http\Controllers\Operator\OperatorReportsController::class, 'show'])->name('reports.show');
            Route::get('/reports/{report}/download', [App\Http\Controllers\Operator\OperatorReportsController::class, 'download'])->name('reports.download');
            Route::delete('/reports/{report}', [App\Http\Controllers\Operator\OperatorReportsController::class, 'destroy'])->name('reports.destroy');
        });




