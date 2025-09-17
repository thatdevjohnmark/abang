<?php

namespace App\Services;

use App\Jobs\ProcessDriverLocationUpdate;
use App\Models\User;
use App\Models\UserLocation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DriverLocationService
{
    /**
     * Update driver location with advanced processing
     */
    public function updateLocation(User $driver, array $locationData): UserLocation
    {
        // Validate driver
        if (!$driver->isDriver()) {
            throw new \InvalidArgumentException('User must be a driver');
        }

        // Validate location data
        $this->validateLocationData($locationData);

        // Check for significant location change (optimization)
        if (!$this->hasSignificantLocationChange($driver, $locationData)) {
            Log::info("Location update skipped - no significant change", [
                'driver_id' => $driver->id
            ]);
            return $driver->location;
        }

        // Dispatch job for background processing
        ProcessDriverLocationUpdate::dispatch($driver->id, $locationData);

        // Return current location (will be updated by job)
        return $driver->location ?? new UserLocation();
    }

    /**
     * Get nearby drivers with optimized query
     */
    public function getNearbyDrivers(float $latitude, float $longitude, float $radius = 5.0, $user = null): \Illuminate\Support\Collection
    {
        $userId = $user ? $user->id : 'all';
        $cacheKey = "nearby_drivers_{$userId}_{$latitude}_{$longitude}_{$radius}";
        
        return Cache::remember($cacheKey, 30, function () use ($latitude, $longitude, $radius, $user) {
            $query = User::where('user_type', 'driver')
                ->where('status', 'active')
                ->whereHas('location')
                ->with(['location', 'vehicles']);

            // Filter by operator assignment
            if ($user && $user->user_type === 'operator') {
                $query->whereHas('driverProfile', function($q) use ($user) {
                    $q->where('operator_id', $user->id);
                });
            } elseif ($user && $user->user_type !== 'superadmin') {
                // Other user types cannot access this endpoint
                $query->whereRaw('1 = 0'); // Return empty result
            }

            return $query->get()
                ->filter(function ($driver) use ($latitude, $longitude, $radius) {
                    if (!$driver->location) return false;
                    
                    $distance = $this->calculateDistance(
                        $latitude, $longitude,
                        (float) $driver->location->latitude, (float) $driver->location->longitude
                    );
                    
                    return $distance <= $radius;
                })
                ->values();
        });
    }

    /**
     * Get all active driver locations with caching
     */
    public function getActiveDriverLocations($user = null): \Illuminate\Support\Collection
    {
        $userId = $user ? $user->id : 'all';
        $cacheKey = "active_driver_locations_{$userId}";
        
        return Cache::remember($cacheKey, 60, function () use ($user) {
            $query = User::where('user_type', 'driver')
                ->where('status', 'active')
                ->whereHas('location')
                ->with(['location', 'vehicles']);

            // Filter by operator assignment
            if ($user && $user->user_type === 'operator') {
                $query->whereHas('driverProfile', function($q) use ($user) {
                    $q->where('operator_id', $user->id);
                });
            } elseif ($user && $user->user_type !== 'superadmin') {
                // Other user types cannot access this endpoint
                $query->whereRaw('1 = 0'); // Return empty result
            }

            return $query->get()
                ->map(function ($driver) {
                    return [
                        'id' => $driver->id,
                        'name' => $driver->name,
                        'location' => $driver->location ? [
                            'latitude' => $driver->location->latitude,
                            'longitude' => $driver->location->longitude,
                            'speed' => $driver->location->speed,
                            'updated_at' => $driver->location->updated_at->toISOString(),
                        ] : null,
                        'vehicles' => $driver->vehicles,
                    ];
                })
                ->values();
        });
    }

    /**
     * Calculate distance between two points using Haversine formula
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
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

    /**
     * Validate location data
     */
    private function validateLocationData(array $locationData): void
    {
        if (!isset($locationData['latitude']) || !isset($locationData['longitude'])) {
            throw new \InvalidArgumentException('Latitude and longitude are required');
        }

        if ($locationData['latitude'] < -90 || $locationData['latitude'] > 90) {
            throw new \InvalidArgumentException('Invalid latitude value');
        }

        if ($locationData['longitude'] < -180 || $locationData['longitude'] > 180) {
            throw new \InvalidArgumentException('Invalid longitude value');
        }
    }

    /**
     * Check if location change is significant enough to process
     */
    private function hasSignificantLocationChange(User $driver, array $locationData): bool
    {
        if (!$driver->location) {
            return true; // First location update
        }

        $distance = $this->calculateDistance(
            (float) $driver->location->latitude,
            (float) $driver->location->longitude,
            (float) $locationData['latitude'],
            (float) $locationData['longitude']
        );

        // Only update if moved more than 10 meters
        return $distance > 0.01; // 0.01 km = 10 meters
    }

    /**
     * Clean up old location data
     */
    public function cleanupOldLocations(int $daysOld = 7): int
    {
        $cutoffDate = now()->subDays($daysOld);
        
        $deletedCount = UserLocation::where('updated_at', '<', $cutoffDate)
            ->whereDoesntHave('user', function ($query) {
                $query->where('user_type', 'driver')
                      ->where('status', 'active');
            })
            ->delete();

        Log::info("Cleaned up old location data", [
            'deleted_count' => $deletedCount,
            'cutoff_date' => $cutoffDate->toISOString()
        ]);

        return $deletedCount;
    }

    /**
     * Get location statistics
     */
    public function getLocationStatistics($user = null): array
    {
        $userId = $user ? $user->id : 'all';
        $cacheKey = "location_statistics_{$userId}";
        
        return Cache::remember($cacheKey, 300, function () use ($user) {
            $baseQuery = User::where('user_type', 'driver');
            
            // Filter by operator assignment
            if ($user && $user->user_type === 'operator') {
                $baseQuery->whereHas('driverProfile', function($q) use ($user) {
                    $q->where('operator_id', $user->id);
                });
            } elseif ($user && $user->user_type !== 'superadmin') {
                // Other user types cannot access this endpoint
                $baseQuery->whereRaw('1 = 0'); // Return empty result
            }

            return [
                'total_drivers' => $baseQuery->count(),
                'active_drivers' => (clone $baseQuery)->where('status', 'active')->count(),
                'drivers_with_location' => (clone $baseQuery)->whereHas('location')->count(),
                'recent_updates' => UserLocation::where('updated_at', '>=', now()->subHour())->count(),
                'average_speed' => UserLocation::whereNotNull('speed')->avg('speed'),
            ];
        });
    }
}
