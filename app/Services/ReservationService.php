<?php

namespace App\Services;

use App\Events\ReservationStatusChanged;
use App\Jobs\SendReservationNotification;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationService
{
    /**
     * Create a new reservation
     */
    public function createReservation(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            // Validate passenger
            $passenger = User::findOrFail($data['passenger_id']);
            if (!$passenger->isPassenger()) {
                throw new \InvalidArgumentException('User must be a passenger');
            }

            // Validate route
            $route = Route::findOrFail($data['route_id']);

            // Create reservation
            $reservation = Reservation::create([
                'passenger_id' => $data['passenger_id'],
                'driver_id' => null, // Will be assigned later
                'route_id' => $data['route_id'],
                'pickup_latitude' => $data['pickup_latitude'],
                'pickup_longitude' => $data['pickup_longitude'],
                'dropoff_latitude' => $data['dropoff_latitude'],
                'dropoff_longitude' => $data['dropoff_longitude'],
                'status' => 'pending',
                'fare' => $this->calculateFare($route, $data),
                'eta' => $this->calculateETA($data),
                'passengers_on_board' => $data['passengers_on_board'] ?? 1,
            ]);

            // Find and assign nearby driver
            $this->assignDriver($reservation);

            // Send notifications
            SendReservationNotification::dispatch($reservation, 'none', 'pending');

            Log::info("Reservation created successfully", [
                'reservation_id' => $reservation->id,
                'passenger_id' => $reservation->passenger_id,
                'driver_id' => $reservation->driver_id,
            ]);

            return $reservation;
        });
    }

    /**
     * Update reservation status
     */
    public function updateReservationStatus(Reservation $reservation, string $newStatus): Reservation
    {
        return DB::transaction(function () use ($reservation, $newStatus) {
            $oldStatus = $reservation->status;
            
            $reservation->update(['status' => $newStatus]);

            // Broadcast status change
            broadcast(new ReservationStatusChanged($reservation, $oldStatus, $newStatus));

            // Send notifications
            SendReservationNotification::dispatch($reservation, $oldStatus, $newStatus);

            Log::info("Reservation status updated", [
                'reservation_id' => $reservation->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]);

            return $reservation;
        });
    }

    /**
     * Assign driver to reservation
     */
    public function assignDriver(Reservation $reservation): ?User
    {
        $driverLocationService = app(DriverLocationService::class);
        
        // Find nearby available drivers
        $nearbyDrivers = $driverLocationService->getNearbyDrivers(
            $reservation->pickup_latitude,
            $reservation->pickup_longitude,
            10.0 // 10km radius
        );

        // Filter available drivers
        $availableDrivers = $nearbyDrivers->filter(function ($driver) {
            return $driver->status === 'active' && 
                   $driver->vehicles->isNotEmpty() &&
                   !$this->hasActiveReservation($driver);
        });

        if ($availableDrivers->isEmpty()) {
            Log::warning("No available drivers found for reservation", [
                'reservation_id' => $reservation->id,
                'pickup_location' => [
                    'lat' => $reservation->pickup_latitude,
                    'lng' => $reservation->pickup_longitude,
                ]
            ]);
            return null;
        }

        // Select best driver (closest with highest rating)
        $bestDriver = $availableDrivers->sortBy(function ($driver) use ($reservation) {
            $distance = $driverLocationService->calculateDistance(
                $reservation->pickup_latitude,
                $reservation->pickup_longitude,
                $driver->location->latitude,
                $driver->location->longitude
            );
            
            // Lower distance and higher rating = better score
            return $distance - ($driver->rating * 0.1);
        })->first();

        // Assign driver
        $reservation->update(['driver_id' => $bestDriver->id]);

        Log::info("Driver assigned to reservation", [
            'reservation_id' => $reservation->id,
            'driver_id' => $bestDriver->id,
            'driver_name' => $bestDriver->name,
        ]);

        return $bestDriver;
    }

    /**
     * Calculate fare based on route and distance
     */
    private function calculateFare(Route $route, array $data): float
    {
        $baseFare = $route->fare_amount ?? 50.0;
        
        // Calculate distance between pickup and dropoff
        $distance = $this->calculateDistance(
            $data['pickup_latitude'],
            $data['pickup_longitude'],
            $data['dropoff_latitude'],
            $data['dropoff_longitude']
        );

        // Add distance-based pricing
        $distanceFare = $distance * 2.0; // ₱2 per km
        
        return round($baseFare + $distanceFare, 2);
    }

    /**
     * Calculate estimated time of arrival
     */
    private function calculateETA(array $data): \DateTime
    {
        // Simple ETA calculation (can be enhanced with real traffic data)
        $distance = $this->calculateDistance(
            $data['pickup_latitude'],
            $data['pickup_longitude'],
            $data['dropoff_latitude'],
            $data['dropoff_longitude']
        );

        $averageSpeed = 30; // km/h
        $etaMinutes = ($distance / $averageSpeed) * 60;
        
        return now()->addMinutes(round($etaMinutes));
    }

    /**
     * Check if driver has active reservation
     */
    private function hasActiveReservation(User $driver): bool
    {
        return Reservation::where('driver_id', $driver->id)
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();
    }

    /**
     * Calculate distance between two points
     */
    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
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
     * Get reservation statistics
     */
    public function getReservationStatistics(): array
    {
        return [
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'accepted_reservations' => Reservation::where('status', 'accepted')->count(),
            'completed_reservations' => Reservation::where('status', 'completed')->count(),
            'cancelled_reservations' => Reservation::where('status', 'cancelled')->count(),
            'today_reservations' => Reservation::whereDate('created_at', today())->count(),
            'average_fare' => Reservation::avg('fare'),
        ];
    }

    /**
     * Clean up old reservations
     */
    public function cleanupOldReservations(int $daysOld = 30): int
    {
        $cutoffDate = now()->subDays($daysOld);
        
        $deletedCount = Reservation::where('created_at', '<', $cutoffDate)
            ->whereIn('status', ['cancelled', 'completed'])
            ->delete();

        Log::info("Cleaned up old reservations", [
            'deleted_count' => $deletedCount,
            'cutoff_date' => $cutoffDate->toISOString()
        ]);

        return $deletedCount;
    }
}
