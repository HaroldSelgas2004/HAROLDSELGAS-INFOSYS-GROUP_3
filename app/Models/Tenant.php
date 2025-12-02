<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'landlord_id',      // ✅ link to landlord user
        'move_in_date',
        'monthly_rent',
        'payment_status',
        'notes',
        'move_out_date',
        'emergency_contact',
    ];

    protected $casts = [
        'move_in_date'  => 'date',
        'move_out_date' => 'date',
        'landlord_id'   => 'integer',
        'monthly_rent'  => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // ✅ landlord that owns this tenant
    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
