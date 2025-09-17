<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'passenger_id' => $this->passenger_id,
            'driver_id' => $this->driver_id,
            'route_id' => $this->route_id,
            'status' => $this->status,
            'fare' => $this->fare,
            'eta' => $this->eta?->toISOString(),
            'passengers_on_board' => $this->passengers_on_board,
            'pickup_location' => [
                'latitude' => $this->pickup_latitude,
                'longitude' => $this->pickup_longitude,
            ],
            'dropoff_location' => [
                'latitude' => $this->dropoff_latitude,
                'longitude' => $this->dropoff_longitude,
            ],
            'passenger' => $this->when($this->relationLoaded('passenger') && $this->passenger, 
                new UserResource($this->passenger)
            ),
            'driver' => $this->when($this->relationLoaded('driver') && $this->driver, 
                new DriverResource($this->driver)
            ),
            'route' => $this->when($this->relationLoaded('route') && $this->route, 
                new RouteResource($this->route)
            ),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
