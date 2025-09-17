<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RideHistory extends Model
{
    protected $table = 'ride_history';

    protected $fillable = [
        'reservation_id',
        'passenger_id',
        'driver_id',
        'started_at',
        'ended_at',
        'total_duration',
        'total_distance',
        'final_fare',
        'rating_by_passenger',
        'external_id',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'total_duration' => 'integer',
        'total_distance' => 'decimal:2',
        'final_fare' => 'decimal:2',
        'rating_by_passenger' => 'integer',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        // Auto-generate UUID for external_id when creating a new record
        static::creating(function ($rideHistory) {
            if (empty($rideHistory->external_id)) {
                $rideHistory->external_id = \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get the reservation that this history belongs to.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Get the passenger for this ride.
     */
    public function passenger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    /**
     * Get the driver for this ride.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
