<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSavedLocation extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'address',
        'latitude',
        'longitude',
        'external_id',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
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
     * Get the user that owns this saved location.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
