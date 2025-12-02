<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomAmenity extends Model
{
    protected $fillable = [
        'room_id',
        'amenity_name',
        'description',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    /**
     * Get the room that owns the amenity.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
