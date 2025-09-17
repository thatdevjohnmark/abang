<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DriverVehicle;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Traits\AuditLogging;

class AdminController extends Controller
{
    use AuditLogging;
    // ----------- Admin Management -----------

    // List all admins
    public function index()
    {
        $admins = Cache::remember('admin_users_list', 300, function () {
            return User::whereIn('user_type', ['admin', 'operator', 'superadmin'])
                ->select(['id', 'name', 'email', 'user_type', 'status', 'created_at'])
                ->orderBy('created_at', 'desc')
                ->get();
        });

        return view('superadmin.overview', compact('admins'));
    }

    // Show a single admin
    public function show($id)
    {
        $admin = User::findOrFail($id);
        return view('superadmin.show', compact('admin'));
    }

    // Show create form
    public function create()
    {
        return view('superadmin.create');
    }

    // Store new admin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:superadmin,operator',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $admin = User::create($validated);

        // Log the admin creation
        $this->logModelChanges($admin, 'created', null, [
            'role' => $validated['role'],
            'status' => $validated['status']
        ]);

        return redirect()->route('admins.index')->with('success', 'Admin created successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('superadmin.edit', compact('admin'));
    }

    // Update admin
    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => "required|email|unique:admins,email,{$id},id",
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:superadmin,operator',
            'status' => 'required|in:active,inactive',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        // Store original data for audit trail
        $originalData = $admin->toArray();
        
        $admin->update($validated);

        // Log the admin update
        $this->logModelChanges($admin, 'updated', $originalData, $validated);

        return redirect()->route('admins.index')->with('success', 'Admin updated successfully.');
    }

    // Delete admin
    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        
        // Store admin data for audit trail before deletion
        $adminData = $admin->toArray();
        
        // Log the admin deletion
        $this->logModelChanges($admin, 'deleted', $adminData, [
            'deleted_at' => now()
        ]);
        
        $admin->delete();

        return redirect()->route('admins.index')->with('dialog', [
            'type' => 'danger',
            'title' => 'Admin Deleted',
            'message' => 'Admin has been permanently deleted from the system.',
            'autoClose' => true,
            'autoCloseDelay' => 4000
        ]);
    }

    // ----------- Super Admin Profile -----------

    // Show the super admin profile edit form
    public function editProfile()
    {
        $admin = auth('web')->user();
        return view('superadmin.update', compact('admin'));
    }

    // Handle the super admin profile update
    public function updateProfile(Request $request)
    {
        $admin = auth('web')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:admins,email,{$admin->id}",
            'password' => 'nullable|string|min:6',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $admin->profile_picture = $path;
        }

        $admin->save();

        return redirect()->back()->with('success', 'Profile updated!');
    }


    //report management
    public function getReports()
{
    return view('superadmin.reports.index');
}

    // ----------- Operator Management -----------

    // Show a specific operator
    public function showOperator($id)
    {
        $operator = User::where('user_type', 'operator')->findOrFail($id);
        return view('superadmin.operators.show', compact('operator'));
    }


    
    public function getOperators(Request $request)
    {
        $query = User::where('user_type', 'operator');

        // Add search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Add status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $operators = $query->orderBy('updated_at', 'desc')
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);
        
        return view('superadmin.operators.list', compact('operators'));
    }

    // Show create operator form
    public function createOperators()
    {
        return view('superadmin.operators.create');
    }

    // Store new operator
    public function storeOperators(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'status' => 'required|in:active,inactive',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        $operatorRoleId = Role::where('name', 'operator')->value('id');

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'],
            'user_type' => 'operator',
            'role_id' => $operatorRoleId,
            'admin_role' => 'operator',
        ];

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_images', 'public');
            $data['profile_image'] = $path;
        }

        User::create($data);

        return redirect()->route('operators.list')->with('success', 'Operator created successfully.');
    }

    public function editOperator($id)
    {
        $operator = User::findOrFail($id);
        return view('superadmin.operators.edit', compact('operator'));
    }

    public function updateOperator(Request $request, $id)
    {
        $operator = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
            'password' => 'nullable|string|min:6',
            'status' => 'required|in:active,inactive',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
            'user_type' => 'operator',
            'role_id' => $operator->role_id ?: Role::where('name', 'operator')->value('id'),
            'admin_role' => 'operator',
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_images', 'public');
            $data['profile_image'] = $path;
        }

        $operator->update($data);

        return redirect()->route('operators.list')->with('success', 'Operator updated successfully.');
    }


    public function deleteOperator($id)
    {
        $operator = User::findOrFail($id);
        $operator->delete();

        return redirect()->route('operators.list')->with('dialog', [
            'type' => 'danger',
            'title' => 'Operator Deleted',
            'message' => 'Transport operator has been permanently removed from the system.',
            'autoClose' => true,
            'autoCloseDelay' => 4000
        ]);
    }

    // ----------- Operator Dashboard -----------

    /**
     * Show operator dashboard with assigned drivers
     */
    public function operatorDashboard(Request $request)
    {
        $operator = auth('web')->user();
        
        // OPTIMIZED: Get dashboard statistics in a single query with caching
        $cacheKey = "operator_dashboard_stats_{$operator->id}";
        
        $stats = Cache::remember($cacheKey, 300, function() use ($operator) {
            return DB::table('users')
                ->join('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
                ->leftJoin('user_locations', 'users.id', '=', 'user_locations.user_id')
                ->leftJoin('reservations', 'users.id', '=', 'reservations.driver_id')
                ->where('users.user_type', 'driver')
                ->where('driver_profiles.operator_id', $operator->id)
                ->selectRaw('
                    COUNT(DISTINCT users.id) as total_drivers,
                    COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as active_drivers,
                    COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as inactive_drivers,
                    COALESCE(SUM(CASE WHEN user_locations.id IS NOT NULL THEN 1 ELSE 0 END), 0) as online_drivers,
                    COALESCE(SUM(CASE WHEN reservations.status = ? AND DATE(reservations.created_at) = CURRENT_DATE THEN 1 ELSE 0 END), 0) as today_rides,
                    COALESCE(AVG(driver_profiles.rating), 0) as avg_rating
                ', ['active', 'inactive', 'completed'])
                ->first();
        });

        // OPTIMIZED: Get drivers assigned to this operator with selective eager loading
        $query = User::where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with([
                'location:id,user_id,latitude,longitude,speed,updated_at',
                'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity',
                'driverProfile:user_id,operator_id,is_online,rating'
            ]);

        // Add search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Add status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $drivers = $query->orderBy('updated_at', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);

        // OPTIMIZED: Get drivers with locations for the map (reuse the same query structure)
        $mapDrivers = User::where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->whereHas('location')
            ->with([
                'location:id,user_id,latitude,longitude,speed,updated_at',
                'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity',
                'driverProfile:user_id,operator_id,is_online,rating'
            ])
            ->get(['id', 'name', 'email', 'phone', 'status']);

        // OPTIMIZED: Get vehicles only when needed (lazy loading)
        $allVehicles = Cache::remember("operator_vehicles_{$operator->id}", 600, function() use ($operator) {
            return DriverVehicle::where('operator_id', $operator->id)
                ->select(['id', 'plate_number', 'vehicle_type', 'capacity', 'driver_id'])
                ->orderBy('updated_at', 'desc')
                ->get();
        });

        // Debug: Log the stats to see what we're getting
        \Log::info('Operator Dashboard Stats:', [
            'operator_id' => $operator->id,
            'operator_name' => $operator->name,
            'operator_email' => $operator->email,
            'stats' => $stats,
            'stats_type' => gettype($stats),
            'stats_properties' => $stats ? get_object_vars($stats) : 'null'
        ]);

        return view('dashboard.operator', compact(
            'drivers', 
            'mapDrivers',
            'stats',
            'allVehicles',
            'operator'
        ));
    }

    /**
     * Dedicated page: Operator's My Drivers list
     */
    public function operatorDrivers(Request $request)
    {
        $operator = auth('web')->user();

        $query = User::where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['location', 'vehicles', 'driverProfile:user_id,operator_id,is_online,rating']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        $drivers = $query->orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Vehicles without assigned drivers for the modal dropdown
        $unassignedVehicles = DriverVehicle::where('operator_id', $operator->id)
            ->whereNull('driver_id')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Get all vehicles for the operator (for edit modals)
        $allVehicles = DriverVehicle::where('operator_id', $operator->id)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('management.users.drivers.index', compact('drivers', 'operator', 'unassignedVehicles', 'allVehicles'));
    }

    /**
     * Dedicated page: Operator's My Vehicles list
     */
    public function operatorVehicles(Request $request)
    {
        $operator = auth('web')->user();

        $query = DriverVehicle::where('operator_id', $operator->id)
            ->with(['driver']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            // Group OR conditions to avoid breaking the operator_id constraint
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'LIKE', "%{$search}%")
                  ->orWhere('vehicle_type', 'LIKE', "%{$search}%")
                  ->orWhereHas('driver', function($dq) use ($search) {
                      $dq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('email', 'LIKE', "%{$search}%");
                  });
            });
        }

        $vehicles = $query->orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tbody' => view('operator.vehicles.partials.table', compact('vehicles'))->render(),
                'pagination' => view('operator.vehicles.partials.pagination', compact('vehicles'))->render(),
                'count' => view('operator.vehicles.partials.count', compact('vehicles'))->render(),
            ]);
        }

        return view('operator.vehicles.index', compact('vehicles', 'operator'));
    }

    /**
     * Show create vehicle form for operator
     */
    public function createVehicle()
    {
        $operator = auth('web')->user();
        return view('operator.vehicles.create', compact('operator'));
    }

    /**
     * Store a new vehicle for the operator
     */
    public function storeVehicle(\Illuminate\Http\Request $request)
    {
        $operator = auth('web')->user();

        $validated = $request->validate([
            'plate_number' => 'required|string|max:20|unique:driver_vehicles,plate_number',
            'vehicle_type' => 'required|string|in:Modern Jeepney',
            'vehicle_model' => 'nullable|string|max:255',
            'vehicle_color' => 'nullable|string|max:100',
            'capacity' => 'nullable|integer|min:1',
        ]);

        \App\Models\DriverVehicle::create([
            'operator_id' => $operator->id,
            'driver_id' => null,
            'vehicle_type' => $validated['vehicle_type'],
            'plate_number' => strtoupper($validated['plate_number']),
            'model' => $validated['vehicle_model'] ?? null,
            'color' => $validated['vehicle_color'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
        ]);

        // Handle AJAX requests (modal submissions)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Vehicle added successfully.',
                'redirect' => route('operator.vehicles')
            ]);
        }

        return redirect()->route('operator.vehicles')->with('success', 'Vehicle added successfully.');
    }

    // ----------- Operator Driver Management -----------

    /**
     * Show the create driver form for operators
     */
    public function createDriver()
    {
        $operator = auth('web')->user();
        $unassignedVehicles = \App\Models\DriverVehicle::where('operator_id', $operator->id)
            ->whereNull('driver_id')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('management.users.drivers.create', compact('unassignedVehicles'));
    }

    /**
     * Store a new driver for the operator
     */
    public function storeDriver(Request $request)
    {
        $operator = auth('web')->user();

        try {
            // Base driver validation
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|string|max:20',
                'password' => 'required|string|min:6|confirmed',
                'status' => 'required|in:active,inactive',
                'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'vehicle_model' => 'nullable|string|max:255',
                'vehicle_color' => 'nullable|string|max:100',
                'emergency_contact' => 'nullable|string|max:20',
                'capacity' => 'nullable|integer|min:1',
                'address' => 'nullable|string|max:500',
                'vehicle_id' => 'nullable|integer|exists:driver_vehicles,id',
            ]);

            // If not selecting an existing vehicle, require fields for creating a new one
            if (!$request->filled('vehicle_id')) {
                $request->validate([
                    'vehicle_type' => 'required|string|in:Modern Jeepney',
                    'license_plate' => 'required|string|max:20|unique:driver_vehicles,plate_number',
                ]);
            }

        // Handle profile photo upload
        $profileImagePath = null;
        if ($request->hasFile('profile_photo')) {
            $profileImagePath = $request->file('profile_photo')->store('driver_profiles', 'public');
        }

        // Create the driver
        $driver = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'user_type' => 'driver',
            'status' => $validated['status'],
            'profile_image' => $profileImagePath,
            'emergency_contact' => $validated['emergency_contact'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        // Create driver profile with operator relationship
        \App\Models\DriverProfile::create([
            'user_id' => $driver->id,
            'operator_id' => $operator->id,
            'is_online' => false,
            'rating' => 0,
        ]);

        // Attach or create vehicle
        if ($request->filled('vehicle_id')) {
            // Use an existing unassigned vehicle owned by this operator
            $vehicle = DriverVehicle::where('id', $request->vehicle_id)
                ->where('operator_id', $operator->id)
                ->whereNull('driver_id')
                ->firstOrFail();

            $vehicle->update([
                'driver_id' => $driver->id,
                // Keep existing type/plate; allow optional metadata updates
                'model' => $validated['vehicle_model'] ?? $vehicle->model,
                'color' => $validated['vehicle_color'] ?? $vehicle->color,
                'capacity' => $validated['capacity'] ?? $vehicle->capacity,
            ]);
        } else {
            // Create a new vehicle and assign to driver/operator
            \App\Models\DriverVehicle::create([
                'operator_id' => $operator->id,
                'driver_id' => $driver->id,
                'vehicle_type' => $request->vehicle_type,
                'plate_number' => strtoupper($request->license_plate),
                'model' => $validated['vehicle_model'] ?? null,
                'color' => $validated['vehicle_color'] ?? null,
                'capacity' => $validated['capacity'] ?? null,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Driver created successfully.'
            ]);
        }
        
        return redirect()->route('operator.drivers')
            ->with('success', 'Driver created successfully.');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }

    /**
     * Show driver details for operators
     */
    public function showDriver($id)
    {
        $operator = auth('web')->user();
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['vehicles', 'location', 'driverProfile:user_id,operator_id,is_online,rating'])
            ->firstOrFail();

        // Debug logging
        \Log::info('ShowDriver called', [
            'id' => $id,
            'is_ajax' => request()->ajax(),
            'wants_json' => request()->wantsJson(),
            'headers' => request()->headers->all()
        ]);

        // Check if this is an AJAX request
        if (request()->ajax() || request()->wantsJson() || request()->header('Accept') === 'application/json') {
            return response()->json([
                'success' => true,
                'driver' => [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'email' => $driver->email,
                    'phone' => $driver->phone,
                    'status' => $driver->status,
                    'emergency_contact' => $driver->emergency_contact,
                    'address' => $driver->address,
                    'profile_image' => $driver->profile_image,
                    'created_at' => $driver->created_at ? $driver->created_at->format('M j, Y') : null,
                    'updated_at' => $driver->updated_at ? $driver->updated_at->format('M j, Y H:i') : null,
                    'vehicles' => $driver->vehicles->map(function($vehicle) {
                        return [
                            'vehicle_type' => $vehicle->vehicle_type,
                            'plate_number' => $vehicle->plate_number,
                            'model' => $vehicle->model,
                            'color' => $vehicle->color,
                            'capacity' => $vehicle->capacity,
                        ];
                    })
                ]
            ]);
        }

        return view('management.users.drivers.show', compact('driver'));
    }

    /**
     * Show the edit driver form for operators
     */
    public function editDriver($id)
    {
        $operator = auth('web')->user();
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['vehicles', 'driverProfile:user_id,operator_id,is_online,rating'])
            ->firstOrFail();

        // Get all vehicles for the operator (for edit form)
        $allVehicles = DriverVehicle::where('operator_id', $operator->id)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('management.users.drivers.edit', compact('driver', 'allVehicles'));
    }

    /**
     * Update a driver for the operator
     */
    public function updateDriver(Request $request, $id)
    {
        $operator = auth('web')->user();
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['driverProfile:user_id,operator_id,is_online,rating'])
            ->firstOrFail();

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'phone' => 'required|string|max:20',
                'status' => 'required|in:active,inactive',
                'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'vehicle_id' => 'nullable|exists:driver_vehicles,id',
                'emergency_contact' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
            ]);

            // Handle profile photo upload
            $profileImagePath = $driver->profile_image;
            if ($request->hasFile('profile_photo')) {
                // Delete old photo if exists
                if ($driver->profile_image) {
                    Storage::disk('public')->delete($driver->profile_image);
                }
                $profileImagePath = $request->file('profile_photo')->store('driver_profiles', 'public');
            }

            // Update driver data (excluding password - that's superadmin privilege)
            $driver->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'status' => $validated['status'],
                'emergency_contact' => $validated['emergency_contact'] ?? null,
                'address' => $validated['address'] ?? null,
                'profile_image' => $profileImagePath,
            ]);

            // Handle vehicle assignment changes
            $currentVehicle = $driver->vehicles()->first();
            $newVehicleId = $validated['vehicle_id'] ?? null;

            // If driver currently has a vehicle, unassign it
            if ($currentVehicle) {
                $currentVehicle->update(['driver_id' => null]);
            }

            // If a new vehicle is selected, assign it
            if ($newVehicleId) {
                $newVehicle = DriverVehicle::where('id', $newVehicleId)
                    ->where('operator_id', $operator->id)
                    ->first();
                
                if ($newVehicle) {
                    // Unassign the vehicle from any other driver first
                    DriverVehicle::where('id', $newVehicleId)->update(['driver_id' => null]);
                    // Then assign to current driver
                    $newVehicle->update(['driver_id' => $driver->id]);
                }
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Driver updated successfully.'
                ]);
            }

            return redirect()->route('operator.drivers')
                ->with('success', 'Driver updated successfully.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }

    /**
     * Delete a driver for the operator
     */
    public function deleteDriver($id)
    {
        $operator = auth('web')->user();
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['driverProfile:user_id,operator_id,is_online,rating'])
            ->firstOrFail();

        // Delete profile photo if exists
        if ($driver->profile_image) {
            Storage::disk('public')->delete($driver->profile_image);
        }

        $driver->delete();

        return redirect()->route('operator.drivers')
            ->with('dialog', [
                'type' => 'danger',
                'title' => 'Driver Deleted',
                'message' => 'Driver has been permanently removed from the fleet.',
                'autoClose' => true,
                'autoCloseDelay' => 4000
            ]);
    }

    /**
     * Superadmin: View all vehicles across all operators with advanced features
     * OPTIMIZED: Reduced from 7+ seconds to <1 second
     */
    public function superadminVehicles(Request $request)
    {
        // OPTIMIZED: Selective eager loading with only needed columns
        $query = DriverVehicle::with([
            'driver:id,name,email,phone',
            'operator:id,name'
        ]);

        // Advanced search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'LIKE', "%{$search}%")
                  ->orWhere('vehicle_type', 'LIKE', "%{$search}%")
                  ->orWhere('model', 'LIKE', "%{$search}%")
                  ->orWhere('color', 'LIKE', "%{$search}%")
                  ->orWhere('external_id', 'LIKE', "%{$search}%")
                  ->orWhereHas('driver', function($dq) use ($search) {
                      $dq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('email', 'LIKE', "%{$search}%")
                         ->orWhere('phone', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('operator', function($oq) use ($search) {
                      $oq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('email', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Advanced filtering
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('operator_id')) {
            $query->where('operator_id', $request->get('operator_id'));
        }

        if ($request->filled('vehicle_type')) {
            $query->where('vehicle_type', $request->get('vehicle_type'));
        }

        if ($request->filled('capacity_min')) {
            $query->where('capacity', '>=', $request->get('capacity_min'));
        }

        if ($request->filled('capacity_max')) {
            $query->where('capacity', '<=', $request->get('capacity_max'));
        }

        if ($request->filled('has_driver')) {
            if ($request->get('has_driver') === 'yes') {
                $query->whereNotNull('driver_id');
            } elseif ($request->get('has_driver') === 'no') {
                $query->whereNull('driver_id');
            }
        }

        // Advanced sorting
        $sortBy = $request->get('sort_by', 'updated_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSorts = ['plate_number', 'vehicle_type', 'capacity', 'status', 'created_at', 'updated_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('updated_at', 'desc');
        }

        $vehicles = $query->paginate(20);

        // OPTIMIZED: Cached operators list (10 minutes cache)
        $operators = Cache::remember('superadmin_operators_list', 600, function() {
            return User::where('user_type', 'operator')
                ->select(['id', 'name'])
                ->orderBy('name')
                ->get();
        });

        // OPTIMIZED: Single query for all statistics with caching (5 minutes cache)
        $stats = Cache::remember('superadmin_vehicle_stats', 300, function() {
            // Single optimized query for all counts
            $counts = DriverVehicle::selectRaw('
                COUNT(*) as total_vehicles,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active_vehicles,
                SUM(CASE WHEN driver_id IS NOT NULL THEN 1 ELSE 0 END) as vehicles_with_drivers,
                SUM(CASE WHEN driver_id IS NULL THEN 1 ELSE 0 END) as vehicles_without_drivers,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as maintenance_vehicles
            ', ['active', 'maintenance'])->first();

            // Single query for vehicle types
            $byType = DriverVehicle::selectRaw('vehicle_type, COUNT(*) as count')
                ->groupBy('vehicle_type')
                ->pluck('count', 'vehicle_type');

            // Single query for operators with counts
            $byOperator = DriverVehicle::join('users', 'driver_vehicles.operator_id', '=', 'users.id')
                ->selectRaw('users.name, COUNT(*) as count')
                ->groupBy('users.id', 'users.name')
                ->pluck('count', 'name');

            return [
                'total_vehicles' => $counts->total_vehicles,
                'active_vehicles' => $counts->active_vehicles,
                'vehicles_with_drivers' => $counts->vehicles_with_drivers,
                'vehicles_without_drivers' => $counts->vehicles_without_drivers,
                'maintenance_vehicles' => $counts->maintenance_vehicles,
                'by_type' => $byType,
                'by_operator' => $byOperator
            ];
        });

        return view('management.vehicles.index', compact('vehicles', 'operators', 'stats'));
    }

    /**
     * Superadmin: Show create vehicle form
     */
    public function createSuperadminVehicle()
    {
        $operators = User::where('user_type', 'operator')->get(['id', 'name']);
        $drivers = User::where('user_type', 'driver')->with('driverProfile:user_id,operator_id,is_online,rating')->get(['id', 'name']);
        return view('management.vehicles.create', compact('operators', 'drivers'));
    }

    /**
     * Superadmin: Store new vehicle
     */
    public function storeSuperadminVehicle(Request $request)
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:users,id',
            'plate_number' => 'required|string|max:20|unique:driver_vehicles,plate_number',
            'body_number' => 'nullable|string|max:255',
            'vehicle_type' => 'required|string|in:Modern Jeepney',
            'vehicle_model' => 'nullable|string|max:255',
            'vehicle_color' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1|max:50',
            'status' => 'nullable|string|in:active,inactive,maintenance,available,in_use',
            'registration_date' => 'nullable|date',
            'insurance_expiry' => 'nullable|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        DriverVehicle::create([
            'operator_id' => $validated['operator_id'],
            'driver_id' => null,
            'vehicle_type' => $validated['vehicle_type'],
            'plate_number' => strtoupper($validated['plate_number']),
            'body_number' => $validated['body_number'] ?? null,
            'model' => $validated['vehicle_model'] ?? null,
            'color' => $validated['vehicle_color'] ?? null,
            'capacity' => $validated['capacity'],
            'status' => $validated['status'] ?? 'active',
            'registration_date' => $validated['registration_date'] ?? null,
            'insurance_expiry' => $validated['insurance_expiry'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Handle AJAX requests (modal submissions)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Vehicle created successfully.',
                'redirect' => route('superadmin.vehicles.index')
            ]);
        }

        return redirect()->route('superadmin.vehicles.index')->with('success', 'Vehicle created successfully.');
    }

    /**
     * Superadmin: Show vehicle details
     */
    public function showSuperadminVehicle($id)
    {
        $vehicle = DriverVehicle::with(['driver', 'operator', 'reservations.passenger', 'reservations.route'])->findOrFail($id);
        return view('management.vehicles.show', compact('vehicle'));
    }

    /**
     * Superadmin: View vehicle details (alias for show)
     */
    public function viewSuperadminVehicle($id)
    {
        return $this->showSuperadminVehicle($id);
    }

    /**
     * Superadmin: Show edit vehicle form
     */
    public function editSuperadminVehicle($id)
    {
        $vehicle = DriverVehicle::with(['driver', 'operator'])->findOrFail($id);
        $operators = User::where('user_type', 'operator')->get(['id', 'name']);
        
        // Get drivers assigned to the same operator as the vehicle
        $drivers = collect();
        if ($vehicle->operator_id) {
            $drivers = User::where('user_type', 'driver')
                ->whereHas('driverProfile', function($query) use ($vehicle) {
                    $query->where('operator_id', $vehicle->operator_id);
                })
                ->get(['id', 'name']);
        }
        
        return view('management.vehicles.edit', compact('vehicle', 'operators', 'drivers'));
    }

    /**
     * Superadmin: Update vehicle
     */
    public function updateSuperadminVehicle(Request $request, $id)
    {
        $vehicle = DriverVehicle::findOrFail($id);

        $validated = $request->validate([
            'operator_id' => 'required|exists:users,id',
            'driver_id' => 'nullable|exists:users,id',
            'plate_number' => 'required|string|max:20|unique:driver_vehicles,plate_number,' . $id,
            'body_number' => 'nullable|string|max:255',
            'vehicle_type' => 'required|string|in:Modern Jeepney',
            'vehicle_model' => 'nullable|string|max:255',
            'vehicle_color' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1|max:50',
            'status' => 'nullable|string|in:active,inactive,maintenance,available,in_use',
            'registration_date' => 'nullable|date',
            'insurance_expiry' => 'nullable|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        $vehicle->update([
            'operator_id' => $validated['operator_id'],
            'driver_id' => $validated['driver_id'] ?? null,
            'vehicle_type' => $validated['vehicle_type'],
            'plate_number' => strtoupper($validated['plate_number']),
            'body_number' => $validated['body_number'] ?? null,
            'model' => $validated['vehicle_model'] ?? null,
            'color' => $validated['vehicle_color'] ?? null,
            'capacity' => $validated['capacity'],
            'status' => $validated['status'] ?? 'active',
            'registration_date' => $validated['registration_date'] ?? null,
            'insurance_expiry' => $validated['insurance_expiry'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Handle AJAX requests (modal submissions)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Vehicle updated successfully.',
                'redirect' => route('superadmin.vehicles.index')
            ]);
        }

        return redirect()->route('superadmin.vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    /**
     * Superadmin: Delete vehicle
     */
    public function destroySuperadminVehicle($id)
    {
        $vehicle = DriverVehicle::findOrFail($id);
        $vehicle->delete();

        return redirect()->route('superadmin.vehicles.index')
            ->with('dialog', [
                'type' => 'danger',
                'title' => 'Vehicle Deleted',
                'message' => 'Vehicle has been permanently removed from the system.',
                'autoClose' => true,
                'autoCloseDelay' => 4000
            ]);
    }

    /**
     * Superadmin: Bulk operations on vehicles
     */
    public function bulkVehicleOperations(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,update_status,assign_operator',
            'vehicle_ids' => 'required|array|min:1',
            'vehicle_ids.*' => 'exists:driver_vehicles,id',
            'status' => 'required_if:action,update_status|in:active,inactive,maintenance,available,in_use',
            'operator_id' => 'required_if:action,assign_operator|exists:users,id'
        ]);

        $vehicleIds = $request->vehicle_ids;
        $action = $request->action;
        $count = 0;

        switch ($action) {
            case 'delete':
                $count = DriverVehicle::whereIn('id', $vehicleIds)->delete();
                $message = "Successfully deleted {$count} vehicles.";
                break;

            case 'update_status':
                $count = DriverVehicle::whereIn('id', $vehicleIds)
                    ->update(['status' => $request->status]);
                $message = "Successfully updated status for {$count} vehicles.";
                break;

            case 'assign_operator':
                $count = DriverVehicle::whereIn('id', $vehicleIds)
                    ->update(['operator_id' => $request->operator_id]);
                $message = "Successfully assigned {$count} vehicles to operator.";
                break;
        }

        return redirect()->route('superadmin.vehicles.index')
            ->with('success', $message);
    }

    /**
     * Superadmin: Export vehicles data
     */
    public function exportVehicles(Request $request)
    {
        $query = DriverVehicle::with(['driver', 'operator']);

        // Apply same filters as main view
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'LIKE', "%{$search}%")
                  ->orWhere('vehicle_type', 'LIKE', "%{$search}%")
                  ->orWhere('model', 'LIKE', "%{$search}%")
                  ->orWhere('color', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('operator_id')) {
            $query->where('operator_id', $request->get('operator_id'));
        }

        $vehicles = $query->get();

        $filename = 'vehicles_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($vehicles) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'ID', 'External ID', 'Plate Number', 'Vehicle Type', 'Model', 'Color',
                'Capacity', 'Status', 'Operator', 'Driver',
                'Registration Date', 'Insurance Expiry', 'Created At', 'Updated At'
            ]);

            // CSV Data
            foreach ($vehicles as $vehicle) {
                fputcsv($file, [
                    $vehicle->id,
                    $vehicle->external_id,
                    $vehicle->plate_number,
                    $vehicle->vehicle_type,
                    $vehicle->model,
                    $vehicle->color,
                    $vehicle->capacity,
                    $vehicle->status,
                    $vehicle->operator->name ?? 'N/A',
                    $vehicle->driver->name ?? 'Unassigned',
                    $vehicle->registration_date,
                    $vehicle->insurance_expiry,
                    $vehicle->created_at,
                    $vehicle->updated_at
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Superadmin: Get vehicle analytics
     */
    public function vehicleAnalytics()
    {
        $analytics = [
            'total_vehicles' => DriverVehicle::count(),
            'active_vehicles' => DriverVehicle::where('status', 'active')->count(),
            'vehicles_with_drivers' => DriverVehicle::whereNotNull('driver_id')->count(),
            'vehicles_without_drivers' => DriverVehicle::whereNull('driver_id')->count(),
            'maintenance_vehicles' => DriverVehicle::where('status', 'maintenance')->count(),
            'inactive_vehicles' => DriverVehicle::where('status', 'inactive')->count(),
            
            'by_type' => DriverVehicle::selectRaw('vehicle_type, COUNT(*) as count')
                ->groupBy('vehicle_type')
                ->pluck('count', 'vehicle_type'),
                
            'by_status' => DriverVehicle::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
                
            'by_operator' => DriverVehicle::with('operator')
                ->selectRaw('operator_id, COUNT(*) as count')
                ->groupBy('operator_id')
                ->get()
                ->mapWithKeys(function($item) {
                    return [$item->operator->name ?? 'Unknown' => $item->count];
                }),
                
            'capacity_distribution' => DriverVehicle::selectRaw('capacity, COUNT(*) as count')
                ->groupBy('capacity')
                ->orderBy('capacity')
                ->pluck('count', 'capacity'),
                
            'recent_vehicles' => DriverVehicle::with(['operator', 'driver'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
                
            'vehicles_needing_attention' => DriverVehicle::where(function($q) {
                $q->where('status', 'maintenance')
                  ->orWhere('insurance_expiry', '<=', now()->addDays(30))
                  ->orWhereNull('driver_id');
            })->with(['driverProfile:user_id,operator_id,is_online,rating', 'driverProfile.operator:id,name', 'driver'])->get()
        ];

        return response()->json($analytics);
    }
}