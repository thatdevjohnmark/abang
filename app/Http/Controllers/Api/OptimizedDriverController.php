<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DriverResource;
use App\Http\Requests\UpdateDriverLocationRequest;
use App\Services\DriverLocationService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class OptimizedDriverController extends Controller
{
    protected $driverLocationService;

    public function __construct(DriverLocationService $driverLocationService)
    {
        $this->driverLocationService = $driverLocationService;
    }

    /**
     * Get all active drivers with optimized queries and caching
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $cacheKey = 'drivers_' . $user->id . '_' . md5(serialize($request->all()));
        
        $result = Cache::remember($cacheKey, 60, function () use ($request, $user) {
            $query = User::where('user_type', 'driver')
                ->with(['vehicles', 'location', 'driverProfile:user_id,operator_id,is_online,rating', 'driverProfile.operator:id,name']);

            // Filter by operator assignment
            if ($user->user_type === 'operator') {
                $query->whereHas('driverProfile', function($q) use ($user) {
                    $q->where('operator_id', $user->id);
                });
            } elseif ($user->user_type === 'superadmin') {
                // Superadmin can see all drivers
                // No additional filtering needed
            } else {
                // Other user types cannot access this endpoint
                $query->whereRaw('1 = 0'); // Return empty result
            }

            // Apply filters
            if ($request->has('status')) {
                $query->where('status', $request->status);
            } else {
                $query->where('status', 'active');
            }

            if ($request->has('available') && $request->available) {
                $query->whereHas('vehicles', function ($q) {
                    $q->where('status', 'active');
                });
            }

            if ($request->has('vehicle_type')) {
                $query->whereHas('vehicles', function ($q) use ($request) {
                    $q->where('vehicle_type', $request->vehicle_type);
                });
            }

            if ($request->has('with_location') && $request->with_location) {
                $query->whereHas('location');
            }

            $drivers = $query->get();

            return [
                'drivers' => DriverResource::collection($drivers),
                'statistics' => $this->driverLocationService->getLocationStatistics($user),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Drivers retrieved successfully',
            'data' => $result['drivers'],
            'statistics' => $result['statistics'],
            'cached' => true,
        ]);
    }

    /**
     * Get specific driver details
     */
    public function show($id)
    {
        $cacheKey = "driver_{$id}";
        
        $driver = Cache::remember($cacheKey, 300, function () use ($id) {
            return User::where('id', $id)
                ->where('user_type', 'driver')
                ->with(['vehicles', 'location', 'driverProfile:user_id,operator_id,is_online,rating', 'driverProfile.operator:id,name'])
                ->first();
        });

        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Driver retrieved successfully',
            'data' => new DriverResource($driver)
        ]);
    }

    /**
     * Get drivers near a specific location with optimized distance calculation
     */
    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:0.1|max:50',
        ]);

        $user = $request->user();
        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $radius = $request->radius ?? 5;

        $drivers = $this->driverLocationService->getNearbyDrivers($latitude, $longitude, $radius, $user);

        return response()->json([
            'success' => true,
            'message' => 'Nearby drivers retrieved successfully',
            'data' => [
                'drivers' => DriverResource::collection($drivers),
                'search_location' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'radius_km' => $radius
                ],
                'count' => $drivers->count()
            ]
        ]);
    }

    /**
     * Get real-time driver locations with caching
     */
    public function locations(Request $request)
    {
        $user = $request->user();
        $locations = $this->driverLocationService->getActiveDriverLocations($user);

        return response()->json([
            'success' => true,
            'message' => 'Driver locations retrieved successfully',
            'data' => $locations,
            'summary' => [
                'total_drivers' => $locations->count(),
                'drivers_with_location' => $locations->where('location', '!=', null)->count(),
                'last_updated' => now()->toISOString(),
            ]
        ]);
    }

    /**
     * Update driver location with background processing
     */
    public function updateLocation(UpdateDriverLocationRequest $request)
    {
        $user = $request->user();
        
        if ($user->user_type !== 'driver') {
            return response()->json([
                'success' => false,
                'message' => 'Only drivers can update location'
            ], 403);
        }

        try {
            $location = $this->driverLocationService->updateLocation($user, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Location update queued successfully',
                'data' => [
                    'location' => $location,
                    'queued' => true,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update location',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get driver statistics
     */
    public function statistics()
    {
        $statistics = $this->driverLocationService->getLocationStatistics();

        return response()->json([
            'success' => true,
            'message' => 'Driver statistics retrieved successfully',
            'data' => $statistics
        ]);
    }

    /**
     * Clear driver location cache
     */
    public function clearCache()
    {
        Cache::forget('active_driver_locations');
        Cache::forget('location_statistics');
        
        // Clear all driver-related cache
        $keys = Cache::getRedis()->keys('*driver*');
        if (!empty($keys)) {
            Cache::getRedis()->del($keys);
        }

        return response()->json([
            'success' => true,
            'message' => 'Driver cache cleared successfully'
        ]);
    }
}
