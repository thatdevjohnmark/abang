<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsersController;

// Show login form
Route::get('/login', fn () => view('login'))->name('login');

// Handle login POST
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    $admin = Admin::where('email', $credentials['email'])->first();

    if ($admin && Hash::check($credentials['password'], $admin->password)) {
        // Login the admin using the admin guard
        Auth::guard('web')->login($admin);

        // Redirect based on role
        if ($admin->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        } elseif ($admin->role === 'operator') {
            return redirect()->route('operator.dashboard');
        } else {
            Auth::guard('web')->logout();
            return back()->with('error', 'Unauthorized role.');
        }
    }

    return back()->with('error', 'Invalid credentials.');
})->name('login.post');

// Logout route
Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// Superadmin dashboard (protected)
Route::get('/superadmin/dashboard', function () {
    return view('superadmin.dashboard');
})->middleware('auth:web')->name('superadmin.dashboard');

// Superadmin profile edit & update
Route::get('/superadmin/profile/edit', [AdminController::class, 'editProfile'])->middleware('auth:web')->name('superadmin.profile.edit');
Route::post('/superadmin/profile/update', [AdminController::class, 'updateProfile'])->middleware('auth:web')->name('superadmin.profile.update');

// Operator dashboard (protected)
Route::get('/operator/dashboard', [AdminController::class, 'operatorDashboard'])->middleware(['auth:web', 'operator'])->name('operator.dashboard');

// Operator: My Drivers page (protected)
Route::get('/operator/drivers', [AdminController::class, 'operatorDrivers'])->middleware(['auth:web', 'operator'])->name('operator.drivers');

//report management

Route::get('/superadmin/reports', [App\Http\Controllers\AdminController::class, 'getReports'])
    ->middleware('auth:web')
    ->name('superadmin.reports');



//get operator list

Route::get('/operators', [AdminController::class, 'getOperators'])->middleware('auth:web')->name('operators.list');
Route::get('/operators/create', [AdminController::class, 'createOperators'])->middleware('auth:web')->name('operators.create');
Route::post('/operators', [AdminController::class, 'storeOperators'])->middleware('auth:web')->name('operators.store');
Route::get('/operators/{id}/edit', [AdminController::class, 'editOperator'])->middleware('auth:web')->name('operators.edit');
Route::post('/operators/{id}', [AdminController::class, 'updateOperator'])->middleware('auth:web')->name('operators.update');
Route::delete('/operators/{id}', [AdminController::class, 'deleteOperator'])->middleware('auth:web')->name('operators.destroy');
Route::get('/operators/{id}', [AdminController::class, 'showOperator'])->middleware('auth:web')->name('operators.show');
Route::get('/superadmin/dashboard', [\App\Http\Controllers\UsersController::class, 'activeDriversCount'])->name('superadmin.dashboard');



// Driver Routes

Route::get('/drivers', [UsersController::class, 'getDrivers'])->middleware('auth:web')->name('drivers.list');
Route::get('/drivers/create', function () {
    return view('drivers.create');
})->middleware('auth:web')->name('drivers.create');
Route::post('/drivers', [UsersController::class, 'storeDriver'])->middleware('auth:web')->name('drivers.store');

// Driver detail routes
Route::get('/drivers/{id}', [UsersController::class, 'showDriver'])->middleware('auth:web')->name('drivers.show');
Route::get('/drivers/{id}/edit', [UsersController::class, 'editDriver'])->middleware('auth:web')->name('drivers.edit');
Route::put('/drivers/{id}', [UsersController::class, 'updateDriver'])->middleware('auth:web')->name('drivers.update');
Route::delete('/drivers/{id}', [UsersController::class, 'deleteDriver'])->middleware('auth:web')->name('drivers.destroy');

Route::get('/drivers/map', [UsersController::class, 'showDriverLocation']);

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
    return view('api-login');
})->name('api.test');

// Modal Test Page
Route::get('/test-modals', function () {
    return view('test-modals');
})->name('test.modals');

// Simple Modal Test Page
Route::get('/simple-modal-test', function () {
    return view('simple-modal-test');
})->name('simple.modal.test');




