<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassengerProfile extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'rating',
    ];

    protected $casts = [
        'rating' => 'float',
    ];

    /**
     * Get the user that owns the passenger profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reservations made by this passenger.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'passenger_id', 'user_id');
    }
}
