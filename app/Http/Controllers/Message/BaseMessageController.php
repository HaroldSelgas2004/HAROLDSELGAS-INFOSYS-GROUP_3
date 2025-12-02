<?php

namespace App\Http\Controllers\Message;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class BaseMessageController extends Controller
{
    /**
     * Ensure conversation rows always store users in sorted order.
     * This prevents duplicate conversation rows.
     */
    protected function getOrCreateConversation(int $user1Id, int $user2Id): Conversation
    {
        // Sort IDs so (1,2) and (2,1) resolve to the same row
        [$smallerId, $largerId] = $user1Id < $user2Id
            ? [$user1Id, $user2Id]
            : [$user2Id, $user1Id];

        return Conversation::firstOrCreate(
            [
                'user1_id' => $smallerId,
                'user2_id' => $largerId,
            ],
            [
                'last_message_id'    => null,
                'last_message_at'    => null,
                'unread_count_user1' => 0,
                'unread_count_user2' => 0,
            ]
        );
    }

    /**
     * Query messages between two users (returns a query builder).
     */
    protected function messagesBetween(int $a, int $b)
    {
        return Message::where(function ($q) use ($a, $b) {
                $q->where('sender_id', $a)->where('receiver_id', $b);
            })
            ->orWhere(function ($q) use ($a, $b) {
                $q->where('sender_id', $b)->where('receiver_id', $a);
            });
    }

    /**
     * Mark a message as read for the authenticated user.
     */
    protected function markMessageRead(Message $message): void
    {
        if ($message->receiver_id !== Auth::id()) {
            abort(403);
        }

        $message->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}
