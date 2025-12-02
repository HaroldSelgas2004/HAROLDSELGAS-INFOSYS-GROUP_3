<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Message\BaseMessageController;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LandlordMessageController extends BaseMessageController
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->middleware(['auth', 'landlord']);
        $this->aiService = $aiService;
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

        return view('landlord.messages.index', compact('conversations', 'totalUnread'));
    }

    public function show($userId)
    {
        $currentUser = Auth::user();
        $otherUser   = User::findOrFail($userId);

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

        // Reset unread count for current user (uses user1/user2 logic in model)
        $conversation->resetUnreadCount($currentUser->id);

        // List all tenants with rooms
        $tenants = User::where('role', 'tenant')
            ->whereHas('tenant.room')
            ->with('tenant.room')
            ->get();

        return view('landlord.messages.show', compact('otherUser', 'messages', 'tenants'));
    }

    public function store(Request $request, $userId)
    {
        $request->validate([
            'message'    => 'required|string|max:5000',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $sender   = Auth::user();
        $receiver = User::findOrFail($userId);

        DB::beginTransaction();

        try {
            // Create or fetch conversation (sorted user1/user2)
            $conversation = $this->getOrCreateConversation($sender->id, $receiver->id);

            // Handle attachment if present
            $attachmentPath = $request->hasFile('attachment')
                ? $request->file('attachment')->store('message_attachments', 'public')
                : null;

            // Create message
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
