<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visitor extends Model
{
    protected $fillable = [
        'tenant_id',
        'visitor_name',
        'phone',
        'purpose',
        'check_in',
        'check_out',
        'notes',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    /**
     * Get the tenant that owns the visitor record.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Check if visitor is currently checked in.
     */
    public function isCheckedIn(): bool
    {
        return $this->check_in !== null && $this->check_out === null;
    }
}
