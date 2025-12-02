<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'room_number',
        'type',
        'floor',
        'capacity',
        'occupied',
        'rent',
        'status',
        'description',
        'amenities',
        'image',
    ];

    protected $casts = [
        'rent'     => 'decimal:2',
        'floor'    => 'integer',
        'capacity' => 'integer',
        'occupied' => 'integer',
    ];

    /**
     * Get the tenants for the room.
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    /**
     * Get the maintenance requests for the room.
     */
    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    /**
     * Check if room is available
     */
    public function isAvailable(): bool
    {
        return $this->status === 'Available' && $this->occupied < $this->capacity;
    }

    /**
     * Check if room is fully occupied
     */
    public function isFullyOccupied(): bool
    {
        return $this->occupied >= $this->capacity;
    }
}
