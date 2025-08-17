<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Route extends Model
{
    use HasFactory;

    protected $table = 'routes';

    protected $fillable = [
        'name',
        'origin_location_id',
        'destination_location_id',
        'distance_km',
        'estimated_time_min',
    ];

    protected $casts = [
        'distance_km' => 'decimal:2',
        'estimated_time_min' => 'integer',
    ];

    /**
     * Get the origin location
     */
    public function originLocation()
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    /**
     * Get the destination location
     */
    public function destinationLocation()
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    /**
     * Get reservations for this route
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Get formatted distance
     */
    public function getFormattedDistanceAttribute()
    {
        return "{$this->distance_km} km";
    }

    /**
     * Get formatted time
     */
    public function getFormattedTimeAttribute()
    {
        $hours = floor($this->estimated_time_min / 60);
        $minutes = $this->estimated_time_min % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }
        return "{$minutes} minutes";
    }

    /**
     * Get route description
     */
    public function getRouteDescriptionAttribute()
    {
        return "{$this->originLocation->name} → {$this->destinationLocation->name}";
    }

    /**
     * Scope to search routes by name
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhereHas('originLocation', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->orWhereHas('destinationLocation', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
    }
}
