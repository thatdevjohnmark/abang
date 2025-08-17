<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    use HasFactory;

    protected $table = 'locations';

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    /**
     * Get routes that start from this location
     */
    public function originRoutes()
    {
        return $this->hasMany(Route::class, 'origin_location_id');
    }

    /**
     * Get routes that end at this location
     */
    public function destinationRoutes()
    {
        return $this->hasMany(Route::class, 'destination_location_id');
    }

    /**
     * Get formatted coordinates
     */
    public function getCoordinatesAttribute()
    {
        return "{$this->latitude}, {$this->longitude}";
    }

    /**
     * Scope to search locations by name
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }

    /**
     * Get distance to another location (in kilometers)
     */
    public function distanceTo($location)
    {
        $lat1 = $this->latitude;
        $lon1 = $this->longitude;
        $lat2 = $location->latitude;
        $lon2 = $location->longitude;

        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        
        return $miles * 1.609344; // Convert to kilometers
    }
}
