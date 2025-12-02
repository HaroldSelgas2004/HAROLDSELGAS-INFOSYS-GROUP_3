<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Utility extends Model
{
    protected $fillable = [
        'room_id',
        'utility_type',
        'month_year',
        'amount',
        'previous_reading',
        'current_reading',
        'consumption',
        'billing_date',
        'due_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'previous_reading' => 'decimal:2',
        'current_reading' => 'decimal:2',
        'consumption' => 'decimal:2',
        'billing_date' => 'date',
        'due_date' => 'date',
    ];

    /**
     * Get the room associated with the utility.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
