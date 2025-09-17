<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverProfile extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'operator_id',
        'is_online',
        'rating',
    ];

    protected $casts = [
        'is_online' => 'boolean',
        'rating' => 'float',
    ];

    /**
     * Get the user that owns the driver profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the operator that manages this driver.
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Get the vehicles owned by this driver.
     */
    public function vehicles()
    {
        return $this->hasMany(DriverVehicle::class, 'driver_id', 'user_id');
    }
}
