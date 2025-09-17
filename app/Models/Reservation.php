<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    protected $fillable = [
        'passenger_id',
        'driver_id',
        'route_id',
        'pickup_latitude',
        'pickup_longitude',
        'dropoff_latitude',
        'dropoff_longitude',
        'status',
        'fare',
        'eta',
        'passengers_on_board',
        'current_location_lat',
        'current_location_lng',
        'external_id',
    ];

    protected $casts = [
        'pickup_latitude' => 'decimal:8',
        'pickup_longitude' => 'decimal:8',
        'dropoff_latitude' => 'decimal:8',
        'dropoff_longitude' => 'decimal:8',
        'fare' => 'decimal:2',
        'eta' => 'datetime',
        'current_location_lat' => 'decimal:8',
        'current_location_lng' => 'decimal:8',
        'passengers_on_board' => 'integer',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        // Auto-generate UUID for external_id when creating a new record
        static::creating(function ($reservation) {
            if (empty($reservation->external_id)) {
                $reservation->external_id = \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get the passenger that made this reservation.
     */
    public function passenger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    /**
     * Get the driver assigned to this reservation.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Get the route for this reservation.
     */
    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Get the ride history record for this reservation.
     */
    public function rideHistory(): HasOne
    {
        return $this->hasOne(RideHistory::class);
    }

    /**
     * Get the tracking records for this reservation.
     */
    public function trackingRecords(): HasMany
    {
        return $this->hasMany(RideTracking::class);
    }
}
