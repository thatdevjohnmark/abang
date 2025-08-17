<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserLocation;
use App\Models\DriverVehicle;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function getDrivers(Request $request)
    {
        $query = User::where('user_type', 'driver')
            ->with(['location', 'vehicles', 'operator']);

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

        $drivers = $query->orderBy('updated_at', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);
        
        return view('drivers.list', compact('drivers'));
    }

    public function createDriver(Request $request)
    {
        return view('drivers.create');
    }  

    public function storeDriver(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'required|string|max:15',
            'status' => 'required|in:active,inactive,banned',
            'operator_id' => 'nullable|exists:admins,id',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'vehicle_type' => 'required|string|max:50',
            'plate_number' => 'required|string|max:20|unique:driver_vehicles,plate_number',
            'capacity' => 'required|integer|min:1|max:50',
        ]);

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
            'operator_id' => $request->operator_id,
            'status' => $request->status,
            'profile_image' => $profileImagePath,
            'rating' => 0, // Start with 0 rating
        ]);

        // Create the driver's vehicle
        DriverVehicle::create([
            'driver_id' => $driver->id,
            'vehicle_type' => $request->vehicle_type,
            'plate_number' => strtoupper($request->plate_number), // Convert to uppercase
            'capacity' => $request->capacity,
        ]);

        return redirect()->route('drivers.list')->with('success', 'Driver and vehicle information created successfully.');
    }

    public function activeDriversCount()
    {
        $activeDriversCount = User::where('user_type', 'driver')
            ->where('status', 'active')
            ->count();

        $drivers = User::where('user_type', 'driver')
            ->with(['location', 'vehicles'])
            ->get();

        return view('superadmin.dashboard', compact('activeDriversCount', 'drivers'));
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
     * Get driver details with vehicle and location
     */
    public function getDriverDetails($driverId)
    {
        $driver = User::where('id', $driverId)
            ->where('user_type', 'driver')
            ->with(['location', 'vehicles'])
            ->firstOrFail();

        return response()->json($driver);
    }

    /**
     * Show driver details
     */
    public function showDriver($id)
    {
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->with(['location', 'vehicles', 'operator'])
            ->firstOrFail();

        return view('drivers.show', compact('driver'));
    }

    /**
     * Show driver edit form
     */
    public function editDriver($id)
    {
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->with(['vehicles'])
            ->firstOrFail();

        $operators = \App\Models\Admin::where('role', 'operator')->get();

        return view('drivers.edit', compact('driver', 'operators'));
    }

    /**
     * Update driver information
     */
    public function updateDriver(Request $request, $id)
    {
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:15',
            'status' => 'required|in:active,inactive,banned',
            'operator_id' => 'nullable|exists:admins,id',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'vehicle_type' => 'nullable|string|max:50',
            'license_plate' => 'nullable|string|max:20',
            'vehicle_model' => 'nullable|string|max:100',
            'vehicle_color' => 'nullable|string|max:50',
            'emergency_contact' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($driver->profile_image) {
                \Storage::disk('public')->delete($driver->profile_image);
            }
            $profileImagePath = $request->file('profile_image')->store('profile_images', 'public');
            $driver->profile_image = $profileImagePath;
        }

        // Update driver information
        $driver->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'operator_id' => $request->operator_id,
            'status' => $request->status,
            'emergency_contact' => $request->emergency_contact,
            'address' => $request->address,
        ]);

        // Update vehicle information
        if ($driver->vehicles->count() > 0 && $request->vehicle_type && $request->license_plate) {
            $vehicle = $driver->vehicles->first();
            $vehicle->update([
                'vehicle_type' => $request->vehicle_type,
                'plate_number' => strtoupper($request->license_plate),
                'model' => $request->vehicle_model,
                'color' => $request->vehicle_color,
            ]);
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

        // Delete profile image if exists
        if ($driver->profile_image) {
            \Storage::disk('public')->delete($driver->profile_image);
        }

        // Delete related data
        $driver->vehicles()->delete();
        $driver->location()->delete();

        // Delete driver
        $driver->delete();

        return redirect()->route('drivers.list')->with('success', 'Driver deleted successfully.');
    }
}
