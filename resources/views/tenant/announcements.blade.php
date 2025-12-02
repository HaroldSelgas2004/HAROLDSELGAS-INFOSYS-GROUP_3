@extends('layouts.tenant')

@section('title', 'Announcements')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Announcements</h2>
        <p class="text-gray-600 mt-1">Stay updated with important notices from management</p>
    </div>

    <!-- Announcements List -->
    <div class="space-y-4">
        @forelse($announcements as $announcement)
        <div class="bg-white rounded-lg shadow overflow-hidden 
                    border-l-4 {{ $announcement->priority === 'Urgent' ? 'border-red-500' : 
                                  ($announcement->priority === 'Important' ? 'border-yellow-500' : 'border-blue-500') }}">
            <div class="p-6">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-3">
                        <!-- Priority Badge -->
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                    {{ $announcement->priority === 'Urgent' ? 'bg-red-100 text-red-800' : 
                                       ($announcement->priority === 'Important' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ $announcement->priority }}
                        </span>
                        
                        <!-- Date -->
                        <span class="text-sm text-gray-500">
                            {{ $announcement->date->format('F d, Y') }}
                        </span>
                    </div>

                    <!-- Icon based on priority -->
                    <div class="bg-{{ $announcement->priority === 'Urgent' ? 'red' : 
                                      ($announcement->priority === 'Important' ? 'yellow' : 'blue') }}-100 rounded-full p-2">
                        @if($announcement->priority === 'Urgent')
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        @elseif($announcement->priority === 'Important')
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        @else
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                        @endif
                    </div>
                </div>

                <!-- Title -->
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $announcement->title }}</h3>

                <!-- Message -->
                <p class="text-gray-700 leading-relaxed">{{ $announcement->message }}</p>

                <!-- Sent To Badge -->
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <span class="text-xs text-gray-500">
                        Sent to: <span class="font-medium">{{ $announcement->sent_to }}</span>
                    </span>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Announcements</h3>
            <p class="text-gray-500">There are no announcements at this time</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($announcements->count() > 0)
    <div class="bg-white rounded-lg shadow px-6 py-4">
        {{ $announcements->links() }}
    </div>
    @endif
</div>
@endsection
