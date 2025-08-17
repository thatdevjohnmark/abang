<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DriverVehicle;
use App\Models\UserLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DriverController extends Controller
{
    /**
     * Get all active drivers
     */
    public function index(Request $request)
    {
        // Start with all drivers (not just active ones for debugging)
        $query = User::where('user_type', 'driver')
            ->with(['vehicles', 'location']);

        // Apply status filter if requested
        if ($request->has('status')) {
            $query->where('status', $request->status);
        } else {
            // Default to active drivers only
            $query->where('status', 'active');
        }

        // Filter by availability
        if ($request->has('available') && $request->available) {
            $query->whereHas('vehicles', function ($q) {
                $q->where('status', 'active');
            });
        }

        // Filter by vehicle type
        if ($request->has('vehicle_type')) {
            $query->whereHas('vehicles', function ($q) use ($request) {
                $q->where('vehicle_type', $request->vehicle_type);
            });
        }

        // Filter by location (only drivers with location)
        if ($request->has('with_location') && $request->with_location) {
            $query->whereHas('location');
        }

        $drivers = $query->get();

        // Add debugging information
        $debug = [
            'total_drivers' => User::where('user_type', 'driver')->count(),
            'active_drivers' => User::where('user_type', 'driver')->where('status', 'active')->count(),
            'drivers_with_location' => User::where('user_type', 'driver')->whereHas('location')->count(),
            'drivers_with_vehicles' => User::where('user_type', 'driver')->whereHas('vehicles')->count(),
            'returned_count' => $drivers->count(),
            'filters_applied' => [
                'status' => $request->status ?? 'active',
                'available' => $request->available ?? false,
                'vehicle_type' => $request->vehicle_type ?? null,
                'with_location' => $request->with_location ?? false,
            ]
        ];

        return response()->json([
            'success' => true,
            'message' => 'Drivers retrieved successfully',
            'data' => $drivers,
            'debug' => $debug
        ]);
    }

    /**
     * Get a specific driver by ID
     */
    public function show($id)
    {
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->with(['vehicles', 'location'])
            ->first();

        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Driver retrieved successfully',
            'data' => $driver
        ]);
    }

    /**
     * Get drivers near a specific location
     */
    public function nearby(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:0.1|max:50', // radius in kilometers
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $radius = $request->radius ?? 5; // default 5km

        // Calculate distance using Haversine formula
        $drivers = User::where('user_type', 'driver')
            ->where('status', 'active')
            ->whereHas('location')
            ->with(['vehicles', 'location'])
            ->get()
            ->filter(function ($driver) use ($latitude, $longitude, $radius) {
                if (!$driver->location) return false;
                
                $distance = $this->calculateDistance(
                    $latitude, $longitude,
                    $driver->location->latitude, $driver->location->longitude
                );
                
                return $distance <= $radius;
            })
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Nearby drivers retrieved successfully',
            'data' => [
                'drivers' => $drivers,
                'search_location' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'radius_km' => $radius
                ]
            ]
        ]);
    }

    /**
     * Get real-time driver locations
     */
    public function locations()
    {
        // Get all drivers with their location info
        $drivers = User::where('user_type', 'driver')
            ->where('status', 'active')
            ->with(['location', 'vehicles'])
            ->get()
            ->map(function ($driver) {
                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'email' => $driver->email,
                    'phone' => $driver->phone,
                    'rating' => $driver->rating,
                    'status' => $driver->status,
                    'location' => $driver->location ? [
                        'latitude' => $driver->location->latitude,
                        'longitude' => $driver->location->longitude,
                        'speed' => $driver->location->speed,
                        'updated_at' => $driver->location->updated_at
                    ] : null,
                    'vehicles' => $driver->vehicles,
                    'has_location' => $driver->location ? true : false,
                    'has_vehicles' => $driver->vehicles->count() > 0
                ];
            });

        // Add summary information
        $summary = [
            'total_drivers' => $drivers->count(),
            'drivers_with_location' => $drivers->where('has_location', true)->count(),
            'drivers_with_vehicles' => $drivers->where('has_vehicles', true)->count(),
            'drivers_online' => $drivers->where('has_location', true)->where('has_vehicles', true)->count()
        ];

        return response()->json([
            'success' => true,
            'message' => 'Driver locations retrieved successfully',
            'data' => $drivers,
            'summary' => $summary
        ]);
    }

    /**
     * Update driver location (for drivers only)
     */
    public function updateLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        // Check if user is a driver
        if ($user->user_type !== 'driver') {
            return response()->json([
                'success' => false,
                'message' => 'Only drivers can update location'
            ], 403);
        }

        // Update or create location
        $user->location()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'speed' => $request->speed,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'data' => [
                'location' => $user->location
            ]
        ]);
    }

    /**
     * Get all drivers (for debugging - includes inactive drivers)
     */
    public function all(Request $request)
    {
        $query = User::where('user_type', 'driver')
            ->with(['vehicles', 'location']);

        // Apply status filter if requested
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $drivers = $query->get();

        // Add detailed debugging information
        $debug = [
            'total_drivers' => User::where('user_type', 'driver')->count(),
            'active_drivers' => User::where('user_type', 'driver')->where('status', 'active')->count(),
            'inactive_drivers' => User::where('user_type', 'driver')->where('status', 'inactive')->count(),
            'banned_drivers' => User::where('user_type', 'driver')->where('status', 'banned')->count(),
            'drivers_with_location' => User::where('user_type', 'driver')->whereHas('location')->count(),
            'drivers_with_vehicles' => User::where('user_type', 'driver')->whereHas('vehicles')->count(),
            'returned_count' => $drivers->count(),
            'status_breakdown' => $drivers->groupBy('status')->map->count()
        ];

        return response()->json([
            'success' => true,
            'message' => 'All drivers retrieved successfully',
            'data' => $drivers,
            'debug' => $debug
        ]);
    }

    /**
     * Calculate distance between two points using Haversine formula
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers 

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
} 