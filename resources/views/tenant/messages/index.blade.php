@extends('layouts.tenant')

@section('title', 'Messages')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-gray-900">Messages</h1>
            <p class="text-gray-600">Chat with your landlord</p>
        </div>
        @if($totalUnread > 0)
            <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full">
                {{ $totalUnread }} unread
            </span>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow">
        @forelse($conversations as $conversation)
            @php
                $otherUser   = $conversation->getOtherUser(auth()->id());
                $unreadCount = $conversation->getUnreadCount(auth()->id());
            @endphp

            @if($otherUser)
                <a href="{{ route('tenant.messages.show', $otherUser->id) }}" 
                   class="flex items-center gap-4 p-6 border-b border-gray-200 hover:bg-gray-50 transition">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white">{{ substr($otherUser->name, 0, 1) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-gray-900 truncate">{{ $otherUser->name }}</h3>
                            @if($conversation->last_message_at)
                                <span class="text-gray-500 text-sm">
                                    {{ $conversation->last_message_at->diffForHumans() }}
                                </span>
                            @endif
                        </div>
                        @if($conversation->lastMessage)
                            <p class="text-gray-600 text-sm truncate">
                                {{ \Illuminate\Support\Str::limit($conversation->lastMessage->message, 60) }}
                            </p>
                        @endif
                    </div>
                    @if($unreadCount > 0)
                        <span class="w-6 h-6 bg-green-600 text-white rounded-full flex items-center justify-center text-xs flex-shrink-0">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
            @endif
        @empty
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <h3 class="text-gray-900 mb-2">No conversations yet</h3>
                <p class="text-gray-600 mb-4">Start a conversation with your landlord</p>
                @if($landlords->count() > 0)
                    <a href="{{ route('tenant.messages.show', $landlords->first()->id) }}" class="btn btn-primary">
                        Start Conversation
                    </a>
                @endif
            </div>
        @endforelse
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
@endsection
