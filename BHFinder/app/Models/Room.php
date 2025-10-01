<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'location',
        'price',
        'type',
    ];

    /**
     * Relationships
     */
    public function photos()
    {
        return $this->hasMany(RoomPhoto::class, 'room_id');
    }

    // Relationship to the User who owns the room
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Alias for landlord (same as user)
    public function landlord()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship to comments
    public function comments()
{
    return $this->hasMany(Comment::class);
}

}
