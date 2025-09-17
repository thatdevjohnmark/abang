<?php

namespace App\Events;

use App\Models\User;
use App\Models\UserLocation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DriverLocationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $driver;
    public $location;
    public $timestamp;

    /**
     * Create a new event instance.
     */
    public function __construct(User $driver, UserLocation $location)
    {
        $this->driver = $driver;
        $this->location = $location;
        $this->timestamp = now()->toISOString();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('driver-locations'),
            new PrivateChannel('admin.driver-locations'),
            new PrivateChannel("operator.{$this->driver->operator_id}.drivers"),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'driver_id' => $this->driver->id,
            'driver_name' => $this->driver->name,
            'driver_status' => $this->driver->status,
            'location' => [
                'latitude' => $this->location->latitude,
                'longitude' => $this->location->longitude,
                'speed' => $this->location->speed,
                'updated_at' => $this->location->updated_at->toISOString(),
            ],
            'vehicles' => $this->driver->vehicles->map(function ($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'plate_number' => $vehicle->plate_number,
                    'vehicle_type' => $vehicle->vehicle_type,
                    'capacity' => $vehicle->capacity,
                ];
            }),
            'timestamp' => $this->timestamp,
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'driver.location.updated';
    }
}
