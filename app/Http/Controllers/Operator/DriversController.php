<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DriverVehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class DriversController extends Controller
{
    public function index(Request $request)
    {
        $operatorId = auth('web')->id();
        $cacheKey = "operator_drivers_{$operatorId}_" . md5(serialize($request->all()));

        // Use caching for better performance
        $data = Cache::remember($cacheKey, 300, function() use ($operatorId, $request) {
            // Base query for drivers with optimized eager loading
            $query = User::where('user_type', 'driver')
                ->whereHas('driverProfile', fn($q) => $q->where('operator_id', $operatorId))
                ->with([
                    'location:id,user_id,latitude,longitude',
                    'vehicles:id,driver_id,plate_number,vehicle_type',
                    'driverProfile:user_id,operator_id'
                ])
                ->select(['id', 'name', 'email', 'phone', 'status', 'created_at']);

            // Apply filters
            if ($search = $request->get('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('phone', 'LIKE', "%{$search}%");
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $request->get('status'));
            }

            // Paginate drivers
            $drivers = $query->latest('updated_at')
                             ->latest('created_at')
                             ->paginate(10)
                             ->withQueryString();

            // Vehicles (both paginated)
            $unassignedVehicles = DriverVehicle::where('operator_id', $operatorId)
                ->whereNull('driver_id')
                ->latest('updated_at')
                ->paginate(10, ['*'], 'unassigned_page')
                ->withQueryString();

            $allVehicles = DriverVehicle::where('operator_id', $operatorId)
                ->latest('updated_at')
                ->paginate(10, ['*'], 'vehicles_page')
                ->withQueryString();

            return compact('drivers', 'unassignedVehicles', 'allVehicles');
        });

        // Get operators for the filter dropdown (not cached as it's static data)
        $operators = User::where('user_type', 'operator')
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        // Add operators to the data array
        $data['operators'] = $operators;

        return view('management.users.drivers.index', $data);
    }


    public function create()
    {
        $operator = auth('web')->user();
        $unassignedVehicles = DriverVehicle::where('operator_id', $operator->id)
            ->whereNull('driver_id')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Get operators for the dropdown
        $operators = User::where('user_type', 'operator')
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('management.users.drivers.create', compact('unassignedVehicles', 'operators'));
    }

    public function store(Request $request)
    {
        $operator = auth('web')->user();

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

        if (!$request->filled('vehicle_id')) {
            $request->validate([
                'vehicle_type' => 'required|string|in:Modern Jeepney',
                'license_plate' => 'required|string|max:20|unique:driver_vehicles,plate_number',
            ]);
        }

        $profileImagePath = null;
        if ($request->hasFile('profile_photo')) {
            $profileImagePath = $request->file('profile_photo')->store('driver_profiles', 'public');
        }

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

        if ($request->filled('vehicle_id')) {
            $vehicle = DriverVehicle::where('id', $request->vehicle_id)
                ->where('operator_id', $operator->id)
                ->whereNull('driver_id')
                ->firstOrFail();

            $vehicle->update([
                'driver_id' => $driver->id,
                'model' => $validated['vehicle_model'] ?? $vehicle->model,
                'color' => $validated['vehicle_color'] ?? $vehicle->color,
                'capacity' => $validated['capacity'] ?? $vehicle->capacity,
            ]);
        } else {
            DriverVehicle::create([
                'operator_id' => $operator->id,
                'driver_id' => $driver->id,
                'vehicle_type' => $request->vehicle_type,
                'plate_number' => strtoupper($request->license_plate),
                'model' => $validated['vehicle_model'] ?? null,
                'color' => $validated['vehicle_color'] ?? null,
                'capacity' => $validated['capacity'] ?? null,
            ]);
        }

        return redirect()->route('operator.drivers')->with('success', 'Driver created successfully.');
    }

    public function show($id)
    {
        $operator = auth('web')->user();
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['vehicles', 'location', 'driverProfile:user_id,operator_id,is_online,rating', 'driverReservations'])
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
                    })
                ]
            ]);
        }

        return view('management.users.drivers.show', compact('driver'));
    }

    public function edit($id)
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

        // Get operators for the dropdown
        $operators = User::where('user_type', 'operator')
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('management.users.drivers.edit', compact('driver', 'allVehicles', 'operators'));
    }

    public function update(Request $request, $id)
    {
        $operator = auth('web')->user();
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['driverProfile:user_id,operator_id,is_online,rating'])
            ->firstOrFail();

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

        $profileImagePath = $driver->profile_image;
        if ($request->hasFile('profile_photo')) {
            if ($driver->profile_image) {
                Storage::disk('public')->delete($driver->profile_image);
            }
            $profileImagePath = $request->file('profile_photo')->store('driver_profiles', 'public');
        }

        $driver->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'status' => $validated['status'],
            'emergency_contact' => $validated['emergency_contact'] ?? null,
            'address' => $validated['address'] ?? null,
            'profile_image' => $profileImagePath,
        ]);

        $currentVehicle = $driver->vehicles()->first();
        $newVehicleId = $validated['vehicle_id'] ?? null;

        if ($currentVehicle) {
            $currentVehicle->update(['driver_id' => null]);
        }

        if ($newVehicleId) {
            $newVehicle = DriverVehicle::where('id', $newVehicleId)
                ->where('operator_id', $operator->id)
                ->first();
            if ($newVehicle) {
                DriverVehicle::where('id', $newVehicleId)->update(['driver_id' => null]);
                $newVehicle->update(['driver_id' => $driver->id]);
            }
        }

        return redirect()->route('operator.drivers')->with('success', 'Driver updated successfully.');
    }

    public function destroy($id)
    {
        $operator = auth('web')->user();
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['driverProfile:user_id,operator_id,is_online,rating'])
            ->firstOrFail();

        if ($driver->profile_image) {
            Storage::disk('public')->delete($driver->profile_image);
        }

        $driver->delete();

        return redirect()->route('operator.drivers')->with('dialog', [
            'type' => 'danger',
            'title' => 'Driver Deleted',
            'message' => 'Driver has been permanently removed from your fleet.',
            'autoClose' => true,
            'autoCloseDelay' => 4000
        ]);
    }
}
