<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RideTracking extends Model
{
    protected $table = 'ride_tracking';

    protected $fillable = [
        'reservation_id',
        'driver_id',
        'latitude',
        'longitude',
        'speed',
        'heading',
        'recorded_at',
        'external_id',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'speed' => 'decimal:2',
        'heading' => 'integer',
        'recorded_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        // Auto-generate UUID for external_id when creating a new record
        static::creating(function ($rideTracking) {
            if (empty($rideTracking->external_id)) {
                $rideTracking->external_id = \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get the reservation that this tracking belongs to.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Get the driver being tracked.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
