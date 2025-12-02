@extends('layouts.tenant')

@section('title', 'Chat with ' . $otherUser->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('tenant.messages.index') }}" class="text-green-600 hover:text-green-700 inline-flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Messages
        </a>
    </div>

    <div class="bg-white rounded-lg shadow flex flex-col" style="height: 600px;">
        <!-- Chat Header -->
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                    <span class="text-white">{{ substr($otherUser->name, 0, 1) }}</span>
                </div>
                <div>
                    <h2 class="text-gray-900">{{ $otherUser->name }}</h2>
                    <p class="text-gray-600 text-sm">Landlord</p>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div id="messagesContainer" class="flex-1 overflow-y-auto p-6 space-y-4">
            @forelse($messages as $message)
                <div class="flex {{ $message->sender_id == auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-md">
                        <div class="flex items-end gap-2 {{ $message->sender_id == auth()->id() ? 'flex-row-reverse' : '' }}">
                            <div class="w-8 h-8 bg-{{ $message->sender_id == auth()->id() ? 'green' : 'gray' }}-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-xs">{{ substr($message->sender->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <div class="px-4 py-2 rounded-lg {{ $message->sender_id == auth()->id() ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-900' }}">
                                    @if($message->is_ai_generated && $message->sender_id != auth()->id())
                                    <div class="flex items-center gap-1 mb-1 text-xs text-purple-600">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                        AI Generated
                                    </div>
                                    @endif
                                    <p class="whitespace-pre-wrap">{{ $message->message }}</p>
                                    @if($message->attachment)
                                    <a href="{{ Storage::url($message->attachment) }}" target="_blank" class="text-sm underline mt-2 block">
                                        View Attachment
                                    </a>
                                    @endif
                                </div>
                                <p class="text-gray-500 text-xs mt-1 {{ $message->sender_id == auth()->id() ? 'text-right' : '' }}">
                                    {{ $message->created_at->format('h:i A') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <p class="text-gray-500">No messages yet. Start the conversation!</p>
                </div>
            @endforelse
        </div>

        <!-- Message Input -->
        <div class="p-6 border-t border-gray-200">
            <form id="messageForm" class="flex gap-4">
                @csrf
                <input type="text" 
                       id="messageInput" 
                       name="message" 
                       placeholder="Type your message..." 
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                       required>
                <button type="submit" class="btn btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.btn {
    @apply px-4 py-2 rounded-lg transition inline-flex items-center justify-center;
}
.btn-primary {
    @apply bg-green-600 text-white hover:bg-green-700;
}
</style>

<script>
// Auto-scroll to bottom
function scrollToBottom() {
    const container = document.getElementById('messagesContainer');
    container.scrollTop = container.scrollHeight;
}

// Send message
document.getElementById('messageForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    
    if (!message) return;
    
    try {
        const response = await fetch('{{ route("tenant.messages.store", $otherUser->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message })
        });
        
        const data = await response.json();
        
        if (data.success) {
            input.value = '';
            location.reload(); // Reload to show new message
        }
    } catch (error) {
        console.error('Error sending message:', error);
        alert('Failed to send message');
    }
});

// Initial scroll
scrollToBottom();

// Refresh messages every 10 seconds
setInterval(() => {
    const container = document.getElementById('messagesContainer');
    const wasAtBottom = container.scrollHeight - container.scrollTop === container.clientHeight;
    
    if (wasAtBottom) {
        location.reload();
    }
}, 10000);
</script>
@endsection
