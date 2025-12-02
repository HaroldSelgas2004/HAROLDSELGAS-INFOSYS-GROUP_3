@extends('layouts.landlord')

@section('title', 'Landlord Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-1">Dashboard Overview</h2>
    <p class="text-gray-600">Welcome back! Here's what's happening today.</p>
</div>

<!-- Dashboard Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Rooms -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm opacity-90">Total Rooms</p>
            <svg class="w-8 h-8 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
        </div>
        <p class="text-3xl font-bold mb-2">{{ $totalRooms }}</p>
        <div class="flex items-center gap-1 text-sm opacity-90">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span>All properties</span>
        </div>
    </div>

    <!-- Occupied -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm opacity-90">Occupied</p>
            <svg class="w-8 h-8 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold mb-2">{{ $occupiedRooms }}</p>
        <div class="flex items-center gap-1 text-sm opacity-90">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span>{{ $totalRooms > 0 ? number_format(($occupiedRooms / $totalRooms) * 100, 1) : 0 }}% occupancy</span>
        </div>
    </div>

    <!-- Vacant -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm opacity-90">Vacant</p>
            <svg class="w-8 h-8 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold mb-2">{{ $vacantRooms }}</p>
        <div class="flex items-center gap-1 text-sm opacity-90">
            <span>{{ $totalRooms > 0 ? number_format(($vacantRooms / $totalRooms) * 100, 1) : 0 }}% available</span>
        </div>
    </div>

    <!-- Monthly Revenue -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm opacity-90">Monthly Revenue</p>
            <svg class="w-8 h-8 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold mb-2">${{ number_format($monthlyRevenue, 0) }}</p>
        <div class="flex items-center gap-1 text-sm opacity-90">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span>Expected monthly</span>
        </div>
    </div>
</div>

<!-- Rooms and Maintenance Preview -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Rooms -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Recent Rooms</h3>
                <a href="{{ route('landlord.rooms') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">View All</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($rooms as $room)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Room {{ $room->room_number }}</p>
                                <span class="inline-block px-2 py-0.5 text-xs rounded 
                                    @if($room->type === 'Solo') bg-cyan-100 text-cyan-800
                                    @elseif($room->type === 'Duo') bg-green-100 text-green-800
                                    @else bg-purple-100 text-purple-800 @endif">
                                    {{ $room->type }}
                                </span>
                            </div>
                        </div>
                        <span class="px-2 py-1 text-xs rounded text-white
                            @if($room->status === 'Available') bg-green-500
                            @elseif($room->status === 'Occupied') bg-blue-500
                            @else bg-orange-500 @endif">
                            {{ $room->status }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-sm text-gray-600">
                            <span>Floor {{ $room->floor }}</span>
                            <span>{{ $room->occupied }}/{{ $room->capacity }}</span>
                        </div>
                        <div class="text-sm text-gray-600">
                            ${{ number_format($room->rent, 0) }}/month
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Maintenance Requests -->
    <div>
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Maintenance</h3>
                <a href="{{ route('landlord.maintenance') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">View All</a>
            </div>

            <div class="space-y-3">
                @forelse($maintenanceRequests as $request)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-800 text-sm">{{ $request->issue }}</h4>
                        <span class="px-2 py-0.5 text-xs rounded
                            @if($request->priority === 'High') bg-red-100 text-red-800
                            @elseif($request->priority === 'Medium') bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800 @endif">
                            {{ $request->priority }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-600 mb-2">Room {{ $request->room->room_number }}</p>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs rounded text-white
                        @if($request->status === 'Pending') bg-orange-500
                        @elseif($request->status === 'In Progress') bg-blue-500
                        @else bg-green-500 @endif">
                        {{ $request->status }}
                    </span>
                </div>
                @empty
                <p class="text-gray-500 text-sm text-center py-4">No pending maintenance requests</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
