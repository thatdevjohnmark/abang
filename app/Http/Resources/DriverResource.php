<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'user_type' => $this->user_type,
            'status' => $this->status,
            'rating' => $this->rating,
            'profile_image' => $this->when($this->profile_image, function () {
                return asset('storage/' . $this->profile_image);
            }),
            'emergency_contact' => $this->emergency_contact,
            'address' => $this->address,
            'operator_id' => $this->operator_id,
            'location' => $this->when($this->relationLoaded('location') && $this->location, 
                new LocationResource($this->location)
            ),
            'vehicles' => $this->when($this->relationLoaded('vehicles'), 
                VehicleResource::collection($this->vehicles)
            ),
            'operator' => $this->when($this->relationLoaded('operator') && $this->operator, 
                new OperatorResource($this->operator)
            ),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
