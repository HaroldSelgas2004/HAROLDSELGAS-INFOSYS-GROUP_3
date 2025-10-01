<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class RoomPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'path',
    ];

    /**
     * Relationship: A photo belongs to a room
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Accessor: Get the full image URL
     */
    public function getUrlAttribute()
    {
        return $this->path 
            ? Storage::disk('public')->url($this->path) 
            : null;
    }


    public function comments()
{
    return $this->hasMany(Comment::class);
}

    /**
     * Auto-append "url" to model output (JSON/array)
     */
    protected $appends = ['url'];
}


