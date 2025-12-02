@extends('layouts.tenant')

@section('title', 'Tenant Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-6 text-white">
        <h1 class="text-2xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}!</h1>
        <p class="text-blue-100">Here's your boarding house overview</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Room Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Your Room</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $tenant->room->room_number ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $tenant->room->type ?? 'N/A' }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Monthly Rent -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Monthly Rent</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($tenant->monthly_rent, 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Due: {{ now()->startOfMonth()->format('M d') }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Payment Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Payment Status</p>
                    <p class="text-2xl font-bold {{ $tenant->payment_status === 'Paid' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $tenant->payment_status }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">This month</p>
                </div>
                <div class="bg-{{ $tenant->payment_status === 'Paid' ? 'green' : 'red' }}-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-{{ $tenant->payment_status === 'Paid' ? 'green' : 'red' }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Maintenance Requests -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Open Requests</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $maintenanceCount }}</p>
                    <p class="text-xs text-gray-500 mt-1">Maintenance</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Recent Payments -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Recent Payments -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">Recent Payments</h2>
                    <a href="{{ route('tenant.payments') }}" class="text-sm text-blue-600 hover:text-blue-700">View All</a>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentPayments as $payment)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-4">
                                <div class="bg-{{ $payment->status === 'Paid' ? 'green' : ($payment->status === 'Pending' ? 'yellow' : 'red') }}-100 rounded-full p-2">
                                    <svg class="w-5 h-5 text-{{ $payment->status === 'Paid' ? 'green' : ($payment->status === 'Pending' ? 'yellow' : 'red') }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $payment->month_year }}</p>
                                    <p class="text-sm text-gray-500">
                                        @if($payment->status === 'Paid')
                                            Paid on {{ $payment->paid_date->format('M d, Y') }}
                                        @else
                                            Due {{ $payment->due_date->format('M d, Y') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">${{ number_format($payment->amount, 2) }}</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $payment->status === 'Paid' ? 'green' : ($payment->status === 'Pending' ? 'yellow' : 'red') }}-100 text-{{ $payment->status === 'Paid' ? 'green' : ($payment->status === 'Pending' ? 'yellow' : 'red') }}-800">
                                    {{ $payment->status }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <p class="text-center text-gray-500 py-8">No payment records found</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Maintenance Requests -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">Maintenance Requests</h2>
                    <a href="{{ route('tenant.maintenance') }}" class="text-sm text-blue-600 hover:text-blue-700">View All</a>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($maintenanceRequests as $request)
                        <div class="flex items-start justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-start space-x-4">
                                <div class="bg-orange-100 rounded-full p-2">
                                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $request->issue }}</p>
                                    <p class="text-sm text-gray-600 mt-1">{{ $request->description }}</p>
                                    <p class="text-xs text-gray-500 mt-2">Submitted {{ $request->date_submitted->format('M d, Y') }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $request->status === 'Completed' ? 'bg-green-100 text-green-800' : 
                                   ($request->status === 'In Progress' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $request->status }}
                            </span>
                        </div>
                        @empty
                        <p class="text-center text-gray-500 py-8">No maintenance requests</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Announcements & Room Info -->
        <div class="space-y-6">
            <!-- Room Details -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Room Details</h2>
                </div>
                <div class="p-6">
                    @if($tenant->room)
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600">Room Number</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $tenant->room->room_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Room Type</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $tenant->room->type }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Floor</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $tenant->room->floor }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Move-in Date</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $tenant->move_in_date->format('M d, Y') }}</p>
                        </div>
                    </div>
                    @else
                    <p class="text-gray-500">No room assigned</p>
                    @endif
                </div>
            </div>

            <!-- Recent Announcements -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">Announcements</h2>
                    <a href="{{ route('tenant.announcements') }}" class="text-sm text-blue-600 hover:text-blue-700">View All</a>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($announcements as $announcement)
                        <div class="p-4 bg-{{ $announcement->priority === 'Urgent' ? 'red' : ($announcement->priority === 'Important' ? 'yellow' : 'blue') }}-50 rounded-lg border border-{{ $announcement->priority === 'Urgent' ? 'red' : ($announcement->priority === 'Important' ? 'yellow' : 'blue') }}-200">
                            <div class="flex items-start justify-between mb-2">
                                <p class="font-medium text-gray-900">{{ $announcement->title }}</p>
                                <span class="text-xs text-gray-500">{{ $announcement->date->format('M d') }}</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $announcement->message }}</p>
                        </div>
                        @empty
                        <p class="text-center text-gray-500 py-8">No announcements</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
