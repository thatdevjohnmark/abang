<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DriverVehicle extends Model
{
    use HasFactory;

    protected $table = 'driver_vehicles';

    protected $fillable = [
        'driver_id',
        'vehicle_type',
        'plate_number',
        'capacity',
        'model',
        'color',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    /**
     * Get the driver that owns this vehicle
     */
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Scope to get vehicles by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('vehicle_type', $type);
    }

    /**
     * Scope to get vehicles with minimum capacity
     */
    public function scopeMinCapacity($query, $capacity)
    {
        return $query->where('capacity', '>=', $capacity);
    }

    /**
     * Get formatted capacity
     */
    public function getFormattedCapacityAttribute()
    {
        return "{$this->capacity} passengers";
    }

    /**
     * Get vehicle info
     */
    public function getVehicleInfoAttribute()
    {
        return "{$this->vehicle_type} - {$this->plate_number}";
    }
}
