<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user1_id',
        'user2_id',
        'last_message_id',
        'last_message_at',
        'unread_count_user1',
        'unread_count_user2',
    ];

    protected $casts = [
        'last_message_at'     => 'datetime',
        'unread_count_user1'  => 'integer',
        'unread_count_user2'  => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user1()
    {
        return $this->belongsTo(User::class, 'user1_id');
    }

    public function user2()
    {
        return $this->belongsTo(User::class, 'user2_id');
    }

    public function lastMessage()
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Reset the unread counter for the given user.
     */
    public function resetUnreadCount(int $userId): void
    {
        if ($userId === $this->user1_id) {
            $field = 'unread_count_user1';
        } elseif ($userId === $this->user2_id) {
            $field = 'unread_count_user2';
        } else {
            return; // user not in this conversation
        }

        $this->forceFill([$field => 0])->save();
    }

    /**
     * Get the "other" participant (User) relative to the given user ID.
     */
    public function getOtherUser(int $currentUserId): ?User
    {
        if ($currentUserId === $this->user1_id) {
            return $this->user2;
        }

        if ($currentUserId === $this->user2_id) {
            return $this->user1;
        }

        return null;
    }

    /**
     * Used in Blade: $conversation->getUnreadCount(auth()->id())
     */
    public function getUnreadCount(int $userId): int
    {
        if ($userId === $this->user1_id) {
            return (int) $this->unread_count_user1;
        }

        if ($userId === $this->user2_id) {
            return (int) $this->unread_count_user2;
        }

        return 0;
    }
}
