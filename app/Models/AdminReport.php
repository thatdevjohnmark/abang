<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminReport extends Model
{
    protected $fillable = [
        'title',
        'generated_by',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    /**
     * Get the admin that generated this report.
     */
    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'generated_by');
    }
}
