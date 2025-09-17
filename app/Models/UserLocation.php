<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserLocation extends Model
{
    use HasFactory;

    protected $table = 'user_locations';

    protected $fillable = [
        'user_id',
        'latitude',
        'longitude',
        'speed',
        'external_id',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'speed' => 'float',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        // Auto-generate UUID for external_id when creating a new record
        static::creating(function ($location) {
            if (empty($location->external_id)) {
                $location->external_id = \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get the user that owns this location
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get only active user locations
     */
    public function scopeActive($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('status', 'active');
        });
    }

    /**
     * Scope to get only driver locations
     */
    public function scopeDrivers($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('user_type', 'driver');
        });
    }

    /**
     * Get formatted coordinates
     */
    public function getCoordinatesAttribute()
    {
        return "{$this->latitude}, {$this->longitude}";
    }

    /**
     * Get formatted speed with unit
     */
    public function getFormattedSpeedAttribute()
    {
        return $this->speed ? "{$this->speed} km/h" : 'N/A';
    }
}
