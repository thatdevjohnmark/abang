<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Route extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'routes';

    protected $fillable = [
        'name',
        'origin_location_id',
        'destination_location_id',
        'fare_amount',
        'distance_km',
        'estimated_time_min',
        'status',
        'waypoints',
        'description',
        'external_id',
    ];

    protected $casts = [
        'fare_amount' => 'decimal:2',
        'distance_km' => 'decimal:2',
        'estimated_time_min' => 'integer',
        'waypoints' => 'array',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        // Auto-generate UUID for external_id when creating a new record
        static::creating(function ($route) {
            if (empty($route->external_id)) {
                $route->external_id = \Illuminate\Support\Str::uuid();
            }
        });
    }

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
        $origin = $this->originLocation?->name ?? 'N/A';
        $destination = $this->destinationLocation?->name ?? 'N/A';
        return "{$origin} → {$destination}";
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

    /**
     * Get the activity log options for the model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'origin_location_id', 'destination_location_id', 'distance_km', 'fare_amount', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Route {$eventName}");
    }
}
