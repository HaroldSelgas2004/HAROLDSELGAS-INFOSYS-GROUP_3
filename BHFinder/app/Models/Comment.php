<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'user_id',
        'content',
        'parent_id', // ✅ allow reply linking
    ];

    // A comment belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A comment belongs to a room
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // ✅ A reply belongs to a parent comment
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    // ✅ A comment can have many replies
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }
}
