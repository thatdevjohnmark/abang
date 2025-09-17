<?php

namespace App\Jobs;

use App\Events\DriverLocationUpdated;
use App\Models\User;
use App\Models\UserLocation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProcessDriverLocationUpdate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $driverId;
    public $locationData;
    public $tries = 3;
    public $timeout = 30;

    /**
     * Create a new job instance.
     */
    public function __construct(int $driverId, array $locationData)
    {
        $this->driverId = $driverId;
        $this->locationData = $locationData;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $driver = User::with(['vehicles', 'location'])->find($this->driverId);
            
            if (!$driver || $driver->user_type !== 'driver') {
                Log::warning("Driver not found or invalid user type", [
                    'driver_id' => $this->driverId
                ]);
                return;
            }

            // Update or create location
            $location = $driver->location()->updateOrCreate(
                ['user_id' => $driver->id],
                [
                    'latitude' => $this->locationData['latitude'],
                    'longitude' => $this->locationData['longitude'],
                    'speed' => $this->locationData['speed'] ?? null,
                ]
            );

            // Update driver's last seen timestamp
            $driver->touch();

            // Cache the location for quick access
            Cache::put("driver_location_{$driver->id}", [
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'speed' => $location->speed,
                'updated_at' => $location->updated_at->toISOString(),
            ], 300); // 5 minutes

            // Broadcast real-time update
            broadcast(new DriverLocationUpdated($driver, $location));

            // Log successful update
            Log::info("Driver location updated successfully", [
                'driver_id' => $driver->id,
                'location' => $location->toArray()
            ]);

        } catch (\Exception $e) {
            Log::error("Failed to process driver location update", [
                'driver_id' => $this->driverId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Driver location update job failed permanently", [
            'driver_id' => $this->driverId,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);
    }
}
