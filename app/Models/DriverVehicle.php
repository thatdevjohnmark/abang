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
        'operator_id', // for easier querying of operator vehicles
        'vehicle_type',
        'plate_number',
        'body_number',
        'model',
        'color',
        'capacity',
        'status',
        'last_location_update',
        'features',
        'registration_date',
        'insurance_expiry',
        'notes',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'fuel_efficiency' => 'decimal:2',
        'features' => 'array',
        'registration_date' => 'date',
        'insurance_expiry' => 'date',
    ];

    /**
     * Boot method to auto-generate UUIDs
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->external_id)) {
                $model->external_id = \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get the driver that owns this vehicle
     */
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Get the operator that owns this vehicle
     */
    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Get the reservations for this vehicle
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'vehicle_id');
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
