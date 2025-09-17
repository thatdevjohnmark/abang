<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RideHistory;
use App\Models\RideTracking;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RideHistoryController extends Controller
{
    /**
     * Get ride history for authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = RideHistory::with(['passenger', 'driver', 'reservation']);

        // Filter based on user type
        if ($user->user_type === 'driver') {
            $query->where('driver_id', $user->id);
        } elseif ($user->user_type === 'passenger') {
            $query->where('passenger_id', $user->id);
        } elseif (in_array($user->user_type, ['operator', 'superadmin'])) {
            // Operators can see their drivers' ride history
            if ($user->user_type === 'operator') {
                $driverIds = $user->drivers->pluck('id');
                $query->whereIn('driver_id', $driverIds);
            }
            // Superadmin can see all ride history
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to ride history'
            ], 403);
        }

        $rideHistory = $query->orderBy('started_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Ride history retrieved successfully',
            'data' => $rideHistory
        ]);
    }

    /**
     * Get specific ride history
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        
        $query = RideHistory::with(['passenger', 'driver', 'reservation']);

        // Filter based on user type
        if ($user->user_type === 'driver') {
            $query->where('driver_id', $user->id);
        } elseif ($user->user_type === 'passenger') {
            $query->where('passenger_id', $user->id);
        } elseif (in_array($user->user_type, ['operator', 'superadmin'])) {
            // Operators can see their drivers' ride history
            if ($user->user_type === 'operator') {
                $driverIds = $user->drivers->pluck('id');
                $query->whereIn('driver_id', $driverIds);
            }
            // Superadmin can see all ride history
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to ride history'
            ], 403);
        }

        $rideHistory = $query->find($id);

        if (!$rideHistory) {
            return response()->json([
                'success' => false,
                'message' => 'Ride history not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Ride history retrieved successfully',
            'data' => $rideHistory
        ]);
    }

    /**
     * Get ride tracking data for a specific reservation
     */
    public function getTracking(Request $request, $reservationId)
    {
        $user = $request->user();
        
        // First, verify the user has access to this reservation
        $reservation = Reservation::find($reservationId);
        
        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Reservation not found'
            ], 404);
        }

        // Check if user has access to this reservation
        $hasAccess = false;
        if ($user->user_type === 'driver' && $reservation->driver_id === $user->id) {
            $hasAccess = true;
        } elseif ($user->user_type === 'passenger' && $reservation->passenger_id === $user->id) {
            $hasAccess = true;
        } elseif (in_array($user->user_type, ['operator', 'superadmin'])) {
            if ($user->user_type === 'operator') {
                $driverIds = $user->drivers->pluck('id');
                $hasAccess = in_array($reservation->driver_id, $driverIds->toArray());
            } else {
                $hasAccess = true; // Superadmin can see all
            }
        }

        if (!$hasAccess) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to reservation tracking'
            ], 403);
        }

        $trackingData = RideTracking::where('reservation_id', $reservationId)
            ->orderBy('recorded_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Ride tracking data retrieved successfully',
            'data' => [
                'reservation' => $reservation,
                'tracking_points' => $trackingData
            ]
        ]);
    }

    /**
     * Create ride tracking point (for drivers)
     */
    public function createTrackingPoint(Request $request)
    {
        $user = $request->user();
        
        // Only drivers can create tracking points
        if ($user->user_type !== 'driver') {
            return response()->json([
                'success' => false,
                'message' => 'Only drivers can create tracking points'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|exists:reservations,id',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|integer|between:0,360',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify the driver is assigned to this reservation
        $reservation = Reservation::find($request->reservation_id);
        if (!$reservation || $reservation->driver_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not assigned to this reservation'
            ], 403);
        }

        $trackingPoint = RideTracking::create([
            'reservation_id' => $request->reservation_id,
            'driver_id' => $user->id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'speed' => $request->speed,
            'heading' => $request->heading,
            'recorded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tracking point created successfully',
            'data' => $trackingPoint
        ], 201);
    }

    /**
     * Get ride statistics for user
     */
    public function getStatistics(Request $request)
    {
        $user = $request->user();
        
        $query = RideHistory::query();

        // Filter based on user type
        if ($user->user_type === 'driver') {
            $query->where('driver_id', $user->id);
        } elseif ($user->user_type === 'passenger') {
            $query->where('passenger_id', $user->id);
        } elseif (in_array($user->user_type, ['operator', 'superadmin'])) {
            // Operators can see their drivers' statistics
            if ($user->user_type === 'operator') {
                $driverIds = $user->drivers->pluck('id');
                $query->whereIn('driver_id', $driverIds);
            }
            // Superadmin can see all statistics
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to ride statistics'
            ], 403);
        }

        $totalRides = $query->count();
        $totalDistance = $query->sum('total_distance');
        $totalEarnings = $query->sum('final_fare');
        $averageRating = $query->avg('rating_by_passenger');
        $totalDuration = $query->sum('total_duration');

        // Get recent rides (last 30 days)
        $recentRides = $query->where('started_at', '>=', now()->subDays(30))->count();

        // Get monthly statistics
        $monthlyStats = $query->selectRaw('
            DATE_FORMAT(started_at, "%Y-%m") as month,
            COUNT(*) as rides_count,
            SUM(total_distance) as total_distance,
            SUM(final_fare) as total_earnings,
            AVG(rating_by_passenger) as avg_rating
        ')
        ->where('started_at', '>=', now()->subMonths(12))
        ->groupBy('month')
        ->orderBy('month', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'Ride statistics retrieved successfully',
            'data' => [
                'total_rides' => $totalRides,
                'total_distance' => round($totalDistance, 2),
                'total_earnings' => round($totalEarnings, 2),
                'average_rating' => round($averageRating, 2),
                'total_duration' => $totalDuration,
                'recent_rides_30_days' => $recentRides,
                'monthly_statistics' => $monthlyStats
            ]
        ]);
    }

    /**
     * Get ride history by date range
     */
    public function getByDateRange(Request $request)
    {
        $user = $request->user();
        
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $query = RideHistory::with(['passenger', 'driver', 'reservation']);

        // Filter based on user type
        if ($user->user_type === 'driver') {
            $query->where('driver_id', $user->id);
        } elseif ($user->user_type === 'passenger') {
            $query->where('passenger_id', $user->id);
        } elseif (in_array($user->user_type, ['operator', 'superadmin'])) {
            // Operators can see their drivers' ride history
            if ($user->user_type === 'operator') {
                $driverIds = $user->drivers->pluck('id');
                $query->whereIn('driver_id', $driverIds);
            }
            // Superadmin can see all ride history
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to ride history'
            ], 403);
        }

        $rideHistory = $query->whereBetween('started_at', [
                $request->start_date,
                $request->end_date . ' 23:59:59'
            ])
            ->orderBy('started_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Ride history for date range retrieved successfully',
            'data' => $rideHistory
        ]);
    }
}
