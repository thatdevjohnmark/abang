<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\UserSavedLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LocationController extends Controller
{
    /**
     * Get all locations
     */
    public function index()
    {
        $locations = Location::all();

        return response()->json([
            'success' => true,
            'message' => 'Locations retrieved successfully',
            'data' => $locations
        ]);
    }

    /**
     * Get specific location
     */
    public function show($id)
    {
        $location = Location::find($id);

        if (!$location) {
            return response()->json([
                'success' => false,
                'message' => 'Location not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Location retrieved successfully',
            'data' => $location
        ]);
    }

    /**
     * Get locations near coordinates
     */
    public function nearby(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'sometimes|numeric|min:0.1|max:50', // radius in kilometers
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
        $radius = $request->radius ?? 10; // default 10km radius

        // Calculate bounding box for efficient querying
        $latRange = $radius / 111.0; // 1 degree latitude ≈ 111 km
        $lngRange = $radius / (111.0 * cos(deg2rad($latitude)));

        $locations = Location::whereBetween('latitude', [$latitude - $latRange, $latitude + $latRange])
            ->whereBetween('longitude', [$longitude - $lngRange, $longitude + $lngRange])
            ->get()
            ->filter(function ($location) use ($latitude, $longitude, $radius) {
                $distance = $this->calculateDistance(
                    $latitude, $longitude,
                    $location->latitude, $location->longitude
                );
                return $distance <= $radius;
            })
            ->map(function ($location) use ($latitude, $longitude) {
                $location->distance = $this->calculateDistance(
                    $latitude, $longitude,
                    $location->latitude, $location->longitude
                );
                return $location;
            })
            ->sortBy('distance')
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Nearby locations retrieved successfully',
            'data' => $locations
        ]);
    }

    /**
     * Save favorite location
     */
    public function saveLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'is_favorite' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        $savedLocation = UserSavedLocation::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'address' => $request->address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'is_favorite' => $request->is_favorite ?? false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Location saved successfully',
            'data' => $savedLocation
        ], 201);
    }

    /**
     * Get user's saved locations
     */
    public function getSavedLocations(Request $request)
    {
        $user = $request->user();
        
        $savedLocations = UserSavedLocation::where('user_id', $user->id)
            ->orderBy('is_favorite', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Saved locations retrieved successfully',
            'data' => $savedLocations
        ]);
    }

    /**
     * Update saved location
     */
    public function updateSavedLocation(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'address' => 'sometimes|string|max:255',
            'latitude' => 'sometimes|numeric|between:-90,90',
            'longitude' => 'sometimes|numeric|between:-180,180',
            'is_favorite' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        $savedLocation = UserSavedLocation::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$savedLocation) {
            return response()->json([
                'success' => false,
                'message' => 'Saved location not found'
            ], 404);
        }

        $savedLocation->update($request->only(['name', 'address', 'latitude', 'longitude', 'is_favorite']));

        return response()->json([
            'success' => true,
            'message' => 'Saved location updated successfully',
            'data' => $savedLocation
        ]);
    }

    /**
     * Delete saved location
     */
    public function deleteSavedLocation(Request $request, $id)
    {
        $user = $request->user();
        
        $savedLocation = UserSavedLocation::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$savedLocation) {
            return response()->json([
                'success' => false,
                'message' => 'Saved location not found'
            ], 404);
        }

        $savedLocation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Saved location deleted successfully'
        ]);
    }

    /**
     * Calculate distance between two coordinates using Haversine formula
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
