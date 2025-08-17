<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'operator_id',
        'status',
        'profile_image',
        'phone',
        'rating',
        'emergency_contact',
        'address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's current location
     */
    public function location()
    {
        return $this->hasOne(UserLocation::class);
    }

    /**
     * Get the user's saved locations
     */
    public function savedLocations()
    {
        return $this->hasMany(UserSavedLocation::class);
    }

    /**
     * Get the driver's vehicles (if user is a driver)
     */
    public function vehicles()
    {
        return $this->hasMany(DriverVehicle::class, 'driver_id');
    }

    /**
     * Check if user is a driver
     */
    public function isDriver()
    {
        return $this->user_type === 'driver';
    }

    /**
     * Check if user is a passenger
     */
    public function isPassenger()
    {
        return $this->user_type === 'passenger';
    }

    /**
     * Get reservations as a passenger
     */
    public function passengerReservations()
    {
        return $this->hasMany(Reservation::class, 'passenger_id');
    }

    /**
     * Get reservations as a driver
     */
    public function driverReservations()
    {
        return $this->hasMany(Reservation::class, 'driver_id');
    }

    /**
     * Get ride history as a passenger
     */
    public function passengerRideHistory()
    {
        return $this->hasMany(RideHistory::class, 'passenger_id');
    }

    /**
     * Get ride history as a driver
     */
    public function driverRideHistory()
    {
        return $this->hasMany(RideHistory::class, 'driver_id');
    }

    /**
     * Get tracking records as a driver
     */
    public function trackingRecords()
    {
        return $this->hasMany(RideTracking::class, 'driver_id');
    }

    /**
     * Get the operator assigned to this driver
     */
    public function operator()
    {
        return $this->belongsTo(Admin::class, 'operator_id');
    }

    /**
     * Check if this driver is assigned to a specific operator
     */
    public function isAssignedTo($operatorId)
    {
        return $this->operator_id == $operatorId;
    }
}
