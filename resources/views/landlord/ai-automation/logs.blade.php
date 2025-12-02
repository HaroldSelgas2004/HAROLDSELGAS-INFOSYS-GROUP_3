@extends('layouts.landlord')

@section('title', 'AI Automation Logs')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('landlord.ai-automation.settings') }}" class="text-blue-600 hover:text-blue-700 inline-flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Settings
        </a>
    </div>

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">AI Automation Logs</h1>
        <p class="text-gray-600">View history of automated messages and actions</p>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Date & Time</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Recipient</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Response</th>
                    <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($logs as $log)
                    @php
                        $typeClass = match($log->automation_type) {
                            'rent_reminder'        => 'bg-blue-100 text-blue-800',
                            'payment_followup'     => 'bg-yellow-100 text-yellow-800',
                            'maintenance_response' => 'bg-green-100 text-green-800',
                            'general_inquiry'      => 'bg-gray-100 text-gray-800',
                            default                => 'bg-gray-100 text-gray-800',
                        };

                        $statusClass = match($log->status) {
                            'completed' => 'bg-green-100 text-green-800',
                            'pending'   => 'bg-yellow-100 text-yellow-800',
                            'failed'    => 'bg-red-100 text-red-800',
                            default     => 'bg-gray-100 text-gray-800',
                        };
                    @endphp
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ optional($log->created_at)->format('M d, Y h:i A') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full {{ $typeClass }}">
                                {{ ucwords(str_replace('_', ' ', $log->automation_type)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ optional($log->user)->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="max-w-xs truncate" title="{{ $log->ai_response }}">
                                {{ Str::limit($log->ai_response, 60) }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusClass }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                        <p class="text-gray-500">No automation logs yet</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($logs->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
