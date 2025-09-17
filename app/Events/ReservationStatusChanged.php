<?php

namespace App\Events;

use App\Models\Reservation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservationStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $reservation;
    public $oldStatus;
    public $newStatus;

    /**
     * Create a new event instance.
     */
    public function __construct(Reservation $reservation, string $oldStatus, string $newStatus)
    {
        $this->reservation = $reservation;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("user.{$this->reservation->passenger_id}.reservations"),
            new PrivateChannel("driver.{$this->reservation->driver_id}.reservations"),
            new PrivateChannel('admin.reservations'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'reservation_id' => $this->reservation->id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'passenger_id' => $this->reservation->passenger_id,
            'driver_id' => $this->reservation->driver_id,
            'route_id' => $this->reservation->route_id,
            'fare' => $this->reservation->fare,
            'pickup_location' => [
                'latitude' => $this->reservation->pickup_latitude,
                'longitude' => $this->reservation->pickup_longitude,
            ],
            'dropoff_location' => [
                'latitude' => $this->reservation->dropoff_latitude,
                'longitude' => $this->reservation->dropoff_longitude,
            ],
            'eta' => $this->reservation->eta,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'reservation.status.changed';
    }
}
