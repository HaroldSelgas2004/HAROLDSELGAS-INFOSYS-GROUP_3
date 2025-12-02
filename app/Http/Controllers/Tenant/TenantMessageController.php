<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Message\BaseMessageController;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Models\SystemNotification; // <-- ADD THIS
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; // <-- For Str::limit()

class TenantMessageController extends BaseMessageController
{
    public function __construct()
    {
        $this->middleware(['auth', 'tenant']);
    }

    public function index()
    {
        $userId = Auth::id();

        $conversations = Conversation::where('user1_id', $userId)
            ->orWhere('user2_id', $userId)
            ->with(['user1', 'user2', 'lastMessage'])
            ->orderByDesc('last_message_at')
            ->get();

        $totalUnread = Message::where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();

        $landlords = User::where('role', 'landlord')->get();

        return view('tenant.messages.index', compact('conversations', 'totalUnread', 'landlords'));
    }

    public function show($userId)
    {
        $currentUser = Auth::user();
        $otherUser   = User::findOrFail($userId);

        if ($otherUser->role !== 'landlord') {
            abort(403);
        }

        $conversation = $this->getOrCreateConversation($currentUser->id, $otherUser->id);

        $messages = $conversation->messages()
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark unread messages as read
        Message::where('receiver_id', $currentUser->id)
            ->where('conversation_id', $conversation->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        // Reset unread count for current user
        $conversation->resetUnreadCount($currentUser->id);

        return view('tenant.messages.show', compact('otherUser', 'messages'));
    }

    public function store(Request $request, $userId)
    {
        $request->validate([
            'message'    => 'required|string|max:5000',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $sender   = Auth::user();      // tenant
        $receiver = User::findOrFail($userId); // landlord

        if ($receiver->role !== 'landlord') {
            return response()->json([
                'success' => false,
                'error'   => 'Unauthorized',
            ], 403);
        }

        DB::beginTransaction();

        try {
            $conversation = $this->getOrCreateConversation($sender->id, $receiver->id);

            $attachmentPath = $request->hasFile('attachment')
                ? $request->file('attachment')->store('message_attachments', 'public')
                : null;

            $message = Message::create([
                'sender_id'       => $sender->id,
                'receiver_id'     => $receiver->id,
                'conversation_id' => $conversation->id,
                'message'         => $request->message,
                'attachment'      => $attachmentPath,
                'message_type'    => 'text',
                'is_ai_generated' => false,
            ]);

            // Determine which unread counter belongs to the receiver
            $field = ($receiver->id === $conversation->user1_id)
                ? 'unread_count_user1'
                : 'unread_count_user2';

            // Atomically update last message + increment unread counter
            Conversation::whereKey($conversation->id)->update([
                'last_message_id' => $message->id,
                'last_message_at' => now(),
                $field            => DB::raw("$field + 1"),
            ]);

            /**
             * Create notification for landlord: new message from tenant
             */
            SystemNotification::create([
                'user_id'    => $receiver->id, // landlord
                'event_type' => 'message_received',
                'icon'       => 'chat',
                'title'      => 'New message from ' . $sender->name,
                'details'    => Str::limit($message->message, 80),
                'url'        => route('landlord.messages.show', $sender->id),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'error'   => 'Failed to send message',
            ], 500);
        }
    }
}
