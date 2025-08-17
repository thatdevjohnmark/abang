<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $table = 'admins';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'status', 'profile_picture'
    ];

    public $timestamps = true;

    protected $hidden = [
        'password',
    ];

    /**
     * Get the admin's activity logs
     */
    public function logs()
    {
        return $this->hasMany(AdminLog::class);
    }

    /**
     * Get the admin's generated reports
     */
    public function reports()
    {
        return $this->hasMany(AdminReport::class, 'generated_by');
    }

    /**
     * Check if admin is superadmin
     */
    public function isSuperadmin()
    {
        return $this->role === 'superadmin';
    }

    /**
     * Check if admin is operator
     */
    public function isOperator()
    {
        return $this->role === 'operator';
    }

    /**
     * Get the drivers assigned to this operator
     */
    public function drivers()
    {
        return $this->hasMany(User::class, 'operator_id')->where('user_type', 'driver');
    }

    /**
     * Get count of drivers assigned to this operator
     */
    public function getDriversCountAttribute()
    {
        return $this->drivers()->count();
    }
}