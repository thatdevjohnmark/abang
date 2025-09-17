<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminData extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'admin_permissions',
        'admin_settings',
    ];

    protected $casts = [
        'admin_settings' => 'array',
    ];

    /**
     * Get the user that owns the admin data.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
