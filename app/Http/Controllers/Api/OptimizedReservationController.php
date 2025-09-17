<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Services\ReservationService;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OptimizedReservationController extends Controller
{
    protected $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    /**
     * Get all reservations with optimized queries and selective eager loading
     */
    public function index(Request $request)
    {
        // More specific cache key with user context
        $userId = auth('sanctum')->id() ?? 'guest';
        $cacheKey = "reservations_{$userId}_" . md5(serialize($request->only(['status', 'passenger_id', 'driver_id', 'date_from', 'date_to', 'page'])));
        
        $result = Cache::remember($cacheKey, 300, function () use ($request) { // Increased cache time to 5 minutes
            // Optimized query with selective column loading
            $query = Reservation::select([
                    'id', 'passenger_id', 'driver_id', 'route_id', 'status', 
                    'fare', 'pickup_latitude', 'pickup_longitude', 
                    'dropoff_latitude', 'dropoff_longitude', 'created_at', 'updated_at'
                ])
                ->with([
                    // Only load necessary columns from relationships
                    'passenger:id,name,email,phone',
                    'driver:id,name,email,phone',
                    'route:id,name,origin,destination,distance,duration'
                ]);

            // Apply filters with optimized conditions
            if ($request->filled('status')) {
                $query->where('status', $request->get('status'));
            }

            if ($request->filled('passenger_id')) {
                $query->where('passenger_id', $request->get('passenger_id'));
            }

            if ($request->filled('driver_id')) {
                $query->where('driver_id', $request->get('driver_id'));
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->get('date_from'));
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->get('date_to'));
            }

            // Optimized pagination with better performance
            $perPage = min($request->get('per_page', 15), 100); // Limit max per page
            $reservations = $query->orderBy('created_at', 'desc')
                                 ->orderBy('id', 'desc') // Secondary sort for consistency
                                 ->paginate($perPage);

            return [
                'reservations' => ReservationResource::collection($reservations->items()),
                'pagination' => [
                    'current_page' => $reservations->currentPage(),
                    'last_page' => $reservations->lastPage(),
                    'per_page' => $reservations->perPage(),
                    'total' => $reservations->total(),
                ],
                'statistics' => $this->reservationService->getReservationStatistics(),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Reservations retrieved successfully',
            'data' => $result['reservations'],
            'pagination' => $result['pagination'],
            'statistics' => $result['statistics'],
        ]);
    }

    /**
     * Create a new reservation
     */
    public function store(Request $request)
    {
        $request->validate([
            'passenger_id' => 'required|exists:users,id',
            'route_id' => 'required|exists:routes,id',
            'pickup_latitude' => 'required|numeric|between:-90,90',
            'pickup_longitude' => 'required|numeric|between:-180,180',
            'dropoff_latitude' => 'required|numeric|between:-90,90',
            'dropoff_longitude' => 'required|numeric|between:-180,180',
            'passengers_on_board' => 'nullable|integer|min:1|max:10',
        ]);

        try {
            $reservation = $this->reservationService->createReservation($request->all());

            // Clear related cache
            Cache::forget('reservations_*');
            Cache::forget('location_statistics');

            return response()->json([
                'success' => true,
                'message' => 'Reservation created successfully',
                'data' => new ReservationResource($reservation)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create reservation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get specific reservation
     */
    public function show($id)
    {
        $cacheKey = "reservation_{$id}";
        
        $reservation = Cache::remember($cacheKey, 300, function () use ($id) {
            return Reservation::with(['passenger', 'driver', 'route'])
                ->find($id);
        });

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Reservation not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Reservation retrieved successfully',
            'data' => new ReservationResource($reservation)
        ]);
    }

    /**
     * Update reservation status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,completed,cancelled'
        ]);

        $reservation = Reservation::find($id);
        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Reservation not found'
            ], 404);
        }

        try {
            $updatedReservation = $this->reservationService->updateReservationStatus(
                $reservation, 
                $request->status
            );

            // Clear related cache
            Cache::forget("reservation_{$id}");
            Cache::forget('reservations_*');

            return response()->json([
                'success' => true,
                'message' => 'Reservation status updated successfully',
                'data' => new ReservationResource($updatedReservation)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update reservation status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get reservation statistics
     */
    public function statistics()
    {
        $statistics = $this->reservationService->getReservationStatistics();

        return response()->json([
            'success' => true,
            'message' => 'Reservation statistics retrieved successfully',
            'data' => $statistics
        ]);
    }

    /**
     * Get user's reservations
     */
    public function userReservations(Request $request)
    {
        $user = $request->user();
        $cacheKey = "user_reservations_{$user->id}_" . md5(serialize($request->all()));
        
        $result = Cache::remember($cacheKey, 60, function () use ($user, $request) {
            $query = Reservation::with(['passenger', 'driver', 'route']);

            if ($user->isPassenger()) {
                $query->where('passenger_id', $user->id);
            } elseif ($user->isDriver()) {
                $query->where('driver_id', $user->id);
            } else {
                return ['reservations' => collect(), 'pagination' => []];
            }

            // Apply filters
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            $perPage = $request->get('per_page', 15);
            $reservations = $query->orderBy('created_at', 'desc')->paginate($perPage);

            return [
                'reservations' => ReservationResource::collection($reservations->items()),
                'pagination' => [
                    'current_page' => $reservations->currentPage(),
                    'last_page' => $reservations->lastPage(),
                    'per_page' => $reservations->perPage(),
                    'total' => $reservations->total(),
                ],
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'User reservations retrieved successfully',
            'data' => $result['reservations'],
            'pagination' => $result['pagination'],
        ]);
    }

    /**
     * Cancel reservation
     */
    public function cancel($id)
    {
        $reservation = Reservation::find($id);
        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Reservation not found'
            ], 404);
        }

        if (!in_array($reservation->status, ['pending', 'accepted'])) {
            return response()->json([
                'success' => false,
                'message' => 'Reservation cannot be cancelled'
            ], 400);
        }

        try {
            $updatedReservation = $this->reservationService->updateReservationStatus(
                $reservation, 
                'cancelled'
            );

            // Clear related cache
            Cache::forget("reservation_{$id}");
            Cache::forget('reservations_*');

            return response()->json([
                'success' => true,
                'message' => 'Reservation cancelled successfully',
                'data' => new ReservationResource($updatedReservation)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel reservation',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
