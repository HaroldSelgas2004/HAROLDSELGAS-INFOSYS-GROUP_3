<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRequest extends Model
{
    protected $fillable = [
        'tenant_id',
        'room_id',
        'issue',
        'description',
        'priority',
        'status',
        'date_submitted',
        'date_completed',
        'photos',
        'admin_notes',
    ];

    protected $casts = [
        'date_submitted' => 'date',
        'date_completed' => 'date',
        'photos' => 'array',
    ];

    /**
     * Get the tenant that owns the maintenance request.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the room that the maintenance request belongs to.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
