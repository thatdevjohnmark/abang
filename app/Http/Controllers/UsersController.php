<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserLocation;
use App\Models\DriverVehicle;
use App\Models\AdminLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Traits\AuditLogging;

class UsersController extends Controller
{
    use AuditLogging;
    public function showWelcomePage()
    {
        // Fetch only online drivers with their latest location and relationships
        $drivers = User::where('role', 'driver')
                       ->where('is_online', 1)
                       ->with(['location', 'vehicles', 'driverProfile:user_id,operator_id,is_online,rating', 'driverProfile.operator:id,name'])
                       ->get();

        return view('welcome', compact('drivers'));
    }

    public function getDrivers(Request $request)
    {
        $query = User::where('user_type', 'driver')
            ->with([
                'location:id,user_id,latitude,longitude',
                'vehicles:id,driver_id,plate_number,vehicle_type',
                'driverProfile:user_id,operator_id',
                'driverProfile.operator:id,name'
            ])
            ->select(['id', 'name', 'email', 'phone', 'status', 'profile_image', 'created_at', 'updated_at']);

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

        // Add operator filter
        if ($request->has('operator') && $request->operator) {
            $query->whereHas('driverProfile', function($q) use ($request) {
                $q->where('operator_id', $request->operator);
            });
        }

        $drivers = $query->orderBy('updated_at', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);

        // Get all operators for the filter dropdown (cached for 1 hour)
        $operators = Cache::remember('operators_list', 3600, function() {
            return User::where('user_type', 'operator')
                ->select(['id', 'name'])
                ->orderBy('name')
                ->get();
        });
        
        // Handle AJAX requests with JSON response
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'drivers' => $drivers->items(),
                    'pagination' => [
                        'current_page' => $drivers->currentPage(),
                        'last_page' => $drivers->lastPage(),
                        'per_page' => $drivers->perPage(),
                        'total' => $drivers->total(),
                        'from' => $drivers->firstItem(),
                        'to' => $drivers->lastItem(),
                        'has_more_pages' => $drivers->hasMorePages(),
                        'links' => $drivers->links()->render()
                    ],
                    'filters' => [
                        'search' => $request->get('search'),
                        'status' => $request->get('status'),
                        'operator' => $request->get('operator')
                    ]
                ]
            ]);
        }
        
        return view('management.users.drivers.index', compact('drivers', 'operators'));
    }

    public function getDriverDetails($id)
    {
        try {
            $driver = User::where('id', $id)
                ->where('user_type', 'driver')
                ->with([
                    'location:id,user_id,latitude,longitude',
                    'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity',
                    'driverProfile:user_id,operator_id',
                    'driverProfile.operator:id,name'
                ])
                ->select(['id', 'name', 'email', 'phone', 'status', 'profile_image', 'emergency_contact', 'address', 'created_at', 'updated_at'])
                ->firstOrFail();

            // Debug: Log the driver data
            \Log::info('Driver details response', [
                'driver_id' => $driver->id,
                'driver_name' => $driver->name,
                'vehicles_count' => $driver->vehicles->count(),
                'vehicles' => $driver->vehicles->toArray()
            ]);

            return response()->json([
                'success' => true,
                'driver' => $driver
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching driver details: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error loading driver details: ' . $e->getMessage()
            ], 500);
        }
    }

    public function createDriver(Request $request)
    {
        // Get all operators
        $operators = User::where('user_type', 'operator')
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
        
        // Get all unassigned vehicles (no driver assigned)
        $unassignedVehicles = DriverVehicle::whereNull('driver_id')
            ->with('operator:id,name')
            ->orderBy('plate_number')
            ->get();
        
        // Get all vehicles for dropdown (for reference)
        $allVehicles = DriverVehicle::with(['driver:id,name', 'operator:id,name'])
            ->orderBy('plate_number')
            ->get();
        
        return view('management.users.drivers.create', compact('operators', 'unassignedVehicles', 'allVehicles'));
    }

    public function editDriver($id)
    {
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->with(['driverProfile:user_id,operator_id,is_online,rating', 'driverProfile.operator:id,name', 'vehicles'])
            ->firstOrFail();
        
        // Get all operators
        $operators = User::where('user_type', 'operator')
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
        
        // Check if this is a modal request
        if (request()->ajax() || request()->wantsJson() || request()->has('modal')) {
            return response()->json([
                'success' => true,
                'html' => view('management.users.drivers.edit', compact('driver', 'operators'))->render()
            ]);
        }
        
        return view('management.users.drivers.edit', compact('driver', 'operators'));
    }
    
    /**
     * Get vehicles by operator (AJAX endpoint)
     */
    public function getVehiclesByOperator(Request $request)
    {
        $operatorId = $request->input('operator_id');
        
        if ($operatorId) {
            // Get vehicles owned by this operator that are unassigned
            $vehicles = DriverVehicle::where('operator_id', $operatorId)
                ->whereNull('driver_id')
                ->orderBy('plate_number')
                ->get(['id', 'plate_number', 'vehicle_type', 'capacity']);
        } else {
            // Get all unassigned vehicles
            $vehicles = DriverVehicle::whereNull('driver_id')
                ->orderBy('plate_number')
                ->get(['id', 'plate_number', 'vehicle_type', 'capacity']);
        }
        
        return response()->json($vehicles);
    }

    public function getVehiclesForOperator($operatorId)
    {
        try {
            // Validate operator ID
            if (empty($operatorId) || !is_numeric($operatorId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid operator ID'
                ], 400);
            }

            // Check if operator exists
            $operator = User::where('id', $operatorId)
                ->where('user_type', 'operator')
                ->first();

            if (!$operator) {
                return response()->json([
                    'success' => false,
                    'message' => 'Operator not found'
                ], 404);
            }

            // Get vehicles owned by this operator that are unassigned
            $vehicles = DriverVehicle::where('operator_id', $operatorId)
                ->whereNull('driver_id')
                ->orderBy('plate_number')
                ->get(['id', 'plate_number', 'vehicle_type', 'capacity', 'body_number']);
            
            return response()->json([
                'success' => true,
                'data' => $vehicles,
                'operator' => $operator->name
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getVehiclesForOperator: ' . $e->getMessage(), [
                'operatorId' => $operatorId,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error loading vehicles: ' . $e->getMessage()
            ], 500);
        }
    }  

    public function storeDriver(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
                'phone' => 'required|string|max:20',
                'status' => 'required|in:active,inactive,banned',
                'operator_id' => 'nullable|exists:users,id',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'vehicle_id' => 'nullable|exists:driver_vehicles,id',
                'vehicle_type' => 'required_without:vehicle_id|string|in:Modern Jeepney',
                'plate_number' => 'required_without:vehicle_id|string|max:20|unique:driver_vehicles,plate_number',
                'capacity' => 'required_without:vehicle_id|integer|min:1|max:50',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }

        // Handle profile image upload
        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $profileImagePath = $request->file('profile_image')->store('profile_images', 'public');
        }

        // Create the driver
        $driver = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'user_type' => 'driver',
            'status' => $request->status,
            'profile_image' => $profileImagePath,
        ]);

        // Create driver profile
        \App\Models\DriverProfile::create([
            'user_id' => $driver->id,
            'operator_id' => $request->operator_id,
            'rating' => 0,
            'is_online' => false,
        ]);

        // Handle vehicle assignment
        $vehicle = null;
        if ($request->vehicle_id) {
            // Assign existing vehicle to driver
            $vehicle = DriverVehicle::findOrFail($request->vehicle_id);
            $vehicle->update(['driver_id' => $driver->id]);
        } else {
            // Create new vehicle for driver
            $vehicle = DriverVehicle::create([
                'driver_id' => $driver->id,
                'operator_id' => $request->operator_id,
                'vehicle_type' => $request->vehicle_type,
                'plate_number' => strtoupper($request->plate_number),
                'capacity' => $request->capacity,
            ]);
        }

        // Log the driver creation
        $this->logModelChanges($driver, 'created', null, [
            'driver_data' => $driver->toArray(),
            'vehicle_data' => $vehicle ? $vehicle->toArray() : null,
            'operator_id' => $request->operator_id
        ]);

        // Return JSON response for AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Driver created successfully with vehicle assignment.',
                'driver' => $driver
            ]);
        }
        
        return redirect()->route('drivers.list')->with('success', 'Driver created successfully with vehicle assignment.');
    }

    public function activeDriversCount()
    {
        // OPTIMIZED: Get all statistics in a single query with caching
        $cacheKey = 'superadmin_dashboard_stats';
        $stats = Cache::remember($cacheKey, 300, function() {
            return DB::table('users')
                ->selectRaw('
                    user_type,
                    COUNT(*) as total_count,
                    SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active_count
                ', ['active'])
                ->whereIn('user_type', ['driver', 'operator'])
                ->groupBy('user_type')
                ->get()
                ->keyBy('user_type');
        });

        // OPTIMIZED: Get drivers with selective eager loading
        $drivers = User::where('user_type', 'driver')
            ->where('status', 'active')
            ->whereHas('location')
            ->with([
                'location:id,user_id,latitude,longitude,speed,updated_at',
                'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity',
                'driverProfile:user_id,operator_id,is_online,rating',
                'driverProfile.operator:id,name'
            ])
            ->get(['id', 'name', 'email', 'phone', 'status']);
        
        // OPTIMIZED: Get operators with minimal data (only for dropdown)
        $operators = Cache::remember('operators_list', 600, function() {
            return User::where('user_type', 'operator')
                ->select(['id', 'name', 'email'])
                ->get();
        });

        // OPTIMIZED: Get vehicles only when needed (lazy loading with minimal data)
        $allVehicles = Cache::remember('all_vehicles_list', 600, function() {
            return DriverVehicle::with(['driver:id,name', 'operator:id,name'])
                ->select(['id', 'plate_number', 'vehicle_type', 'driver_id', 'operator_id'])
                ->orderBy('plate_number')
                ->get();
        });

        // Extract stats for backward compatibility
        $activeDriversCount = $stats->get('driver')->active_count ?? 0;
        $totalDriversCount = $stats->get('driver')->total_count ?? 0;
        $operatorsCount = $stats->get('operator')->total_count ?? 0;

        return view('dashboard.superadmin', compact(
            'activeDriversCount', 
            'drivers', 
            'operatorsCount', 
            'totalDriversCount', 
            'operators', 
            'allVehicles'
        ));
    }

    /**
     * Superadmin optimized dashboard: drivers with current locations + KPIs
     */
    public function optimizedDashboard()
    {
        // OPTIMIZED: Reuse the cached stats from activeDriversCount method
        $cacheKey = 'superadmin_dashboard_stats';
        $stats = Cache::remember($cacheKey, 300, function() {
            return DB::table('users')
                ->selectRaw('
                    user_type,
                    COUNT(*) as total_count,
                    SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active_count
                ', ['active'])
                ->whereIn('user_type', ['driver', 'operator'])
                ->groupBy('user_type')
                ->get()
                ->keyBy('user_type');
        });

        // OPTIMIZED: Get drivers with selective eager loading
        $drivers = User::where('user_type', 'driver')
            ->whereHas('location')
            ->with([
                'location:id,user_id,latitude,longitude,speed,updated_at',
                'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity',
                'driverProfile:user_id,operator_id,is_online,rating',
                'driverProfile.operator:id,name'
            ])
            ->get(['id', 'name', 'email', 'phone', 'status']);

        // Extract stats for backward compatibility
        $totalDriversCount = $stats->get('driver')->total_count ?? 0;
        $activeDriversCount = $stats->get('driver')->active_count ?? 0;
        $operatorsCount = $stats->get('operator')->total_count ?? 0;

        return view('superadmin.optimized-dashboard', compact(
            'drivers', 'totalDriversCount', 'activeDriversCount', 'operatorsCount'
        ));
    }

    public function showDriverLocation()
    {
        $drivers = User::where('user_type', 'driver')
            ->where('status', 'active')
            ->with('location')
            ->get();
        return view('partials.map', compact('drivers'));
    }

    /**
     * Update driver location
     */
    public function updateDriverLocation(Request $request, $driverId)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0',
        ]);

        $driver = User::findOrFail($driverId);
        
        // Update or create location
        $driver->location()->updateOrCreate(
            ['user_id' => $driver->id],
            [
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'speed' => $request->speed,
            ]
        );

        return response()->json(['message' => 'Location updated successfully']);
    }


    /**
     * Show driver details
     */
    public function showDriver($id)
    {
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->with(['location', 'vehicles', 'driverProfile:user_id,operator_id,is_online,rating', 'driverProfile.operator:id,name'])
            ->firstOrFail();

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
                    }),
                    'operator' => $driver->driverProfile && $driver->driverProfile->operator ? [
                        'id' => $driver->driverProfile->operator->id,
                        'name' => $driver->driverProfile->operator->name,
                    ] : null
                ]
            ]);
        }

        return view('management.users.drivers.show', compact('driver'));
    }

    public function updateDriver(Request $request, $id)
    {
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->firstOrFail();

        // Store original data for audit trail
        $originalData = $driver->toArray();
        $originalOperatorId = $driver->driverProfile ? $driver->driverProfile->operator_id : null;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,banned',
            'operator_id' => 'nullable|exists:users,id,user_type,operator',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'emergency_contact' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:1000',
        ]);

        // Handle profile image upload
        $imageChanged = false;
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists and is a valid stored path
            if ($driver->profile_image && !str_contains($driver->profile_image, 'tmp')) {
                \Storage::disk('public')->delete($driver->profile_image);
            }
            $profileImagePath = $request->file('profile_image')->store('profile_images', 'public');
            $driver->profile_image = $profileImagePath;
            $imageChanged = true;
        } else {
            // Clean up any temporary file paths that might be stored
            if ($driver->profile_image && str_contains($driver->profile_image, 'tmp')) {
                $driver->profile_image = null;
                $imageChanged = true;
            }
        }

        // Update driver information
        $driver->update($validated);

        // Update driver's operator
        $operatorChanged = false;
        if ($driver->driverProfile) {
            $newOperatorId = $validated['operator_id'];
            if ($originalOperatorId != $newOperatorId) {
                $driver->driverProfile->update(['operator_id' => $newOperatorId]);
                $operatorChanged = true;
            }
        }

        // Create comprehensive audit log
        $changes = [];
        foreach ($validated as $field => $newValue) {
            if (isset($originalData[$field]) && $originalData[$field] != $newValue) {
                $changes[$field] = [
                    'old' => $originalData[$field],
                    'new' => $newValue
                ];
            }
        }

        if ($imageChanged) {
            $changes['profile_image'] = [
                'old' => $originalData['profile_image'],
                'new' => $driver->profile_image
            ];
        }

        if ($operatorChanged) {
            $changes['operator_id'] = [
                'old' => $originalOperatorId,
                'new' => $validated['operator_id']
            ];
        }

        // Log the driver update if there were changes
        if (!empty($changes)) {
            $this->logModelChanges($driver, 'updated', $originalData, $changes);
        }
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Driver updated successfully.']);
        }

        return redirect()->route('drivers.list')->with('success', 'Driver information updated successfully.');
    }

    /**
     * Delete driver
     */
    public function deleteDriver($id)
    {
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->firstOrFail();

        // Store driver data for audit trail before deletion
        $driverData = $driver->toArray();
        $vehiclesData = $driver->vehicles->toArray();
        $locationData = $driver->location ? $driver->location->toArray() : null;

        // Delete profile image if exists
        if ($driver->profile_image) {
            \Storage::disk('public')->delete($driver->profile_image);
        }

        // Delete related data
        $driver->vehicles()->delete();
        $driver->location()->delete();

        // Log the driver deletion
        $this->logModelChanges($driver, 'deleted', $driverData, [
            'deleted_vehicles' => $vehiclesData,
            'deleted_location' => $locationData,
            'deleted_at' => now()
        ]);

        // Delete driver
        $driver->delete();

        return redirect()->route('drivers.list')->with('dialog', [
            'type' => 'danger',
            'title' => 'Driver Deleted',
            'message' => 'Driver has been permanently removed from the system.',
            'autoClose' => true,
            'autoCloseDelay' => 4000
        ]);
    }

    
}
