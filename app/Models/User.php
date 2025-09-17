<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasRoles, LogsActivity;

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
        'status',
        'profile_image',
        'phone',
        'emergency_contact',
        'address',
        'external_id',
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
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        // Auto-generate UUID for external_id when creating a new user
        static::creating(function ($user) {
            if (empty($user->external_id)) {
                $user->external_id = \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get the user's driver profile (if user is a driver)
     */
    public function driverProfile()
    {
        return $this->hasOne(DriverProfile::class);
    }

    /**
     * Get the user's passenger profile (if user is a passenger)
     */
    public function passengerProfile()
    {
        return $this->hasOne(PassengerProfile::class);
    }

    /**
     * Get the user's admin data (if user is admin/operator/superadmin)
     */
    public function adminData()
    {
        return $this->hasOne(AdminData::class);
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
     * Get the operator's owned vehicles (if user is an operator)
     */
    public function ownedVehicles()
    {
        return $this->hasMany(DriverVehicle::class, 'operator_id');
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
     * Get the operator assigned to this driver (via driver profile)
     */
    public function operator()
    {
        return $this->hasOneThrough(
            User::class,          // The final model we want to access (an operator User)
            DriverProfile::class, // The intermediate model
            'user_id',            // Foreign key on DriverProfile table...
            'id',                 // Foreign key on User table (for operator)...
            'id',                 // Local key on User table (for this driver)...
            'operator_id'       // Local key on DriverProfile table...
        );
    }

    /**
     * Get the drivers assigned to this operator
     */
    public function drivers()
    {
        return $this->hasManyThrough(
            User::class,
            DriverProfile::class,
            'operator_id', // Foreign key on driver_profiles table
            'id', // Foreign key on users table
            'id', // Local key on users table
            'user_id' // Local key on driver_profiles table
        );
    }

    /**
     * Check if this driver is assigned to a specific operator
     */
    public function isAssignedTo($operatorId)
    {
        return $this->relationLoaded('driverProfile') && $this->driverProfile && $this->driverProfile->operator_id == $operatorId;
    }

    /**
     * Get the user's role
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get user's direct permissions
     */
    public function permissions(): MorphToMany
    {
        return $this->morphToMany(
            Permission::class,
            'model',
            'model_has_permissions',
            'model_id',
            'permission_id'
        );
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        // Use Spatie's hasPermissionTo method
        return $this->hasPermissionTo($permission);
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermissionTo($permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all of the given permissions
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check if user is superadmin
     */
    public function isSuperadmin(): bool
    {
        return ($this->role && $this->role->name === 'superadmin') || $this->user_type === 'superadmin';
    }

    /**
     * Check if user is operator
     */
    public function isOperator(): bool
    {
        return ($this->role && $this->role->name === 'operator') || $this->user_type === 'operator';
    }

    /**
     * Check if user is admin (superadmin, operator, or admin)
     */
    public function isAdmin(): bool
    {
        return in_array($this->user_type, ['admin', 'operator', 'superadmin']) || 
               $this->isSuperadmin() || $this->isOperator();
    }

    /**
     * Check if user is admin type (admin user_type)
     */
    public function isAdminType(): bool
    {
        return $this->user_type === 'admin';
    }

    /**
     * Check if user is operator type (operator user_type)
     */
    public function isOperatorType(): bool
    {
        return $this->user_type === 'operator';
    }

    /**
     * Check if user is superadmin type (superadmin user_type)
     */
    public function isSuperadminType(): bool
    {
        return $this->user_type === 'superadmin';
    }

    /**
     * Get the user's rating (from appropriate profile)
     */
    public function getRatingAttribute()
    {
        if ($this->isDriver() && $this->relationLoaded('driverProfile') && $this->driverProfile) {
            return $this->driverProfile->rating;
        }
        if ($this->isPassenger() && $this->relationLoaded('passengerProfile') && $this->passengerProfile) {
            return $this->passengerProfile->rating;
        }
        return 0;
    }

    /**
     * Get the user's online status (for drivers)
     */
    public function getIsOnlineAttribute()
    {
        if ($this->isDriver() && $this->relationLoaded('driverProfile') && $this->driverProfile) {
            return $this->driverProfile->is_online;
        }
        return false;
    }

    /**
     * Get the user's operator ID (for drivers)
     */
    public function getOperatorIdAttribute()
    {
        if ($this->isDriver() && $this->relationLoaded('driverProfile') && $this->driverProfile) {
            return $this->driverProfile->operator_id;
        }
        return null;
    }

    /**
     * Get admin permissions (for admin users)
     */
    public function getAdminPermissionsAttribute()
    {
        if ($this->isAdmin() && $this->relationLoaded('adminData') && $this->adminData) {
            return $this->adminData->admin_permissions;
        }
        return null;
    }

    /**
     * Get admin settings (for admin users)
     */
    public function getAdminSettingsAttribute()
    {
        if ($this->isAdmin() && $this->relationLoaded('adminData') && $this->adminData) {
            return $this->adminData->admin_settings;
        }
        return null;
    }

    /**
     * Get user's permissions as array
     */
    public function getPermissionsArray(): array
    {
        // Use Spatie's built-in method to get all permissions
        return $this->getAllPermissions()->pluck('name')->toArray();
    }

    /**
     * Accessor: full URL to the user's profile image
     */
    public function getProfileImageUrlAttribute(): ?string
    {
        if ($this->profile_image) {
            // Skip temporary file paths
            if (str_contains($this->profile_image, 'tmp') || str_contains($this->profile_image, '\\')) {
                return null;
            }
            
            // Check if the file exists as stored
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->profile_image)) {
                try {
                    return \Illuminate\Support\Facades\Storage::disk('public')->url($this->profile_image);
                } catch (\Throwable $e) {
                    // Failsafe for cases where url generation fails
                    return asset('storage/' . $this->profile_image);
                }
            }
            
            // If not found, try to find it in common directories
            $possiblePaths = [
                $this->profile_image,
                'profile_images/' . basename($this->profile_image),
                'driver_profiles/' . basename($this->profile_image),
                'profile_pictures/' . basename($this->profile_image)
            ];
            
            foreach ($possiblePaths as $path) {
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                    try {
                        return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                    } catch (\Throwable $e) {
                        return asset('storage/' . $path);
                    }
                }
            }
        }
        return null;
    }

    /**
     * Get the activity log options for the model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'status', 'user_type', 'profile_image'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "User {$eventName}");
    }
}
