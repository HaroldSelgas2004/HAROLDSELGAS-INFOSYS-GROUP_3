@extends('layouts.landlord')

@section('title', 'Rooms Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Rooms Management</h2>
            <p class="text-gray-600 mt-1">Manage all boarding house rooms</p>
        </div>
        <button onclick="document.getElementById('newRoomModal').classList.remove('hidden')" 
                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add New Room
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Rooms</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalRooms }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Occupied</p>
                    <p class="text-2xl font-bold text-green-600">{{ $occupiedRooms }}</p>
                </div>
            <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Available</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $availableRooms }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Maintenance</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $maintenanceRooms }}</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Rooms Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($rooms as $room)
        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition-shadow">
            <div class="h-48 bg-gradient-to-br {{ $room->type === 'Solo' ? 'from-blue-400 to-blue-600' : 
                                                     ($room->type === 'Duo' ? 'from-purple-400 to-purple-600' : 'from-green-400 to-green-600') }}">
                <div class="h-full flex items-center justify-center text-white">
                    <div class="text-center">
                        <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <p class="text-3xl font-bold">{{ $room->room_number }}</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Room {{ $room->room_number }}</h3>
                        <p class="text-sm text-gray-600">{{ $room->type }} • Floor {{ $room->floor }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                        {{ $room->status === 'Available' ? 'bg-blue-100 text-blue-800' : 
                           ($room->status === 'Occupied' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800') }}">
                        {{ $room->status }}
                    </span>
                </div>

                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Capacity:</span>
                        <span class="font-medium">{{ $room->capacity }} person(s)</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Occupied:</span>
                        <span class="font-medium">{{ $room->occupied }}/{{ $room->capacity }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Rent:</span>
                        <span class="font-semibold text-blue-600">${{ number_format($room->rent, 2) }}/mo</span>
                    </div>
                </div>

               <div class="flex space-x-2">
    {{-- Edit: go to edit page --}}
    <a href="{{ route('landlord.rooms.edit', $room) }}"
       class="flex-1 px-3 py-2 bg-blue-600 text-white text-sm rounded-lg text-center hover:bg-blue-700">
        Edit
    </a>

    {{-- Delete: submit DELETE form --}}
    <form action="{{ route('landlord.rooms.destroy', $room) }}"
          method="POST"
          class="flex-1"
          onsubmit="return confirm('Are you sure you want to delete Room {{ $room->room_number }}? This action cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="w-full px-3 py-2 border border-red-300 text-red-600 text-sm rounded-lg hover:bg-red-50">
            Delete
        </button>
    </form>
</div>

            </div>
        </div>
        @endforeach
    </div>

    @if($rooms->count() > 0)
    <div class="bg-white rounded-lg shadow px-6 py-4">
        {{ $rooms->links() }}
    </div>
    @endif
</div>

<!-- New Room Modal -->
<div id="newRoomModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-900">Add New Room</h3>
            <button onclick="document.getElementById('newRoomModal').classList.add('hidden')" 
                    class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('landlord.rooms.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Number</label>
                    <input type="text" name="room_number" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Type</label>
                    <select name="type" id="roomType" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="Solo">Solo</option>
                        <option value="Duo">Duo</option>
                        <option value="Squad">Squad</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Floor</label>
                    <input type="number" name="floor" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                    <input type="number" name="capacity" id="capacityInput" min="1" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Rent</label>
                    <input type="number" name="rent" step="0.01" min="0" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="statusSelect" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="Available">Available</option>
                        <option value="Occupied">Occupied</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>

                <!-- Currently Occupied (dynamic) -->
                <div id="occupiedWrapper" class="col-span-2 hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Currently Occupied
                    </label>
                    <select name="occupied" id="occupiedSelect"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <!-- options added dynamically -->
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        Select how many beds/slots are currently taken.
                    </p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" 
                        onclick="document.getElementById('newRoomModal').classList.add('hidden')"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Add Room
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const roomType        = document.getElementById('roomType');
    const capacityInput   = document.getElementById('capacityInput');
    const statusSelect    = document.getElementById('statusSelect');
    const occupiedWrapper = document.getElementById('occupiedWrapper');
    const occupiedSelect  = document.getElementById('occupiedSelect');

    // Enforce capacity rules based on room type
    function applyCapacityRules() {
        if (roomType.value === 'Solo') {
            capacityInput.value = 1;
            capacityInput.readOnly = true; // fixed
        } else if (roomType.value === 'Duo') {
            capacityInput.value = 2;
            capacityInput.readOnly = true; // fixed
        } else if (roomType.value === 'Squad') {
            capacityInput.readOnly = false; // free to edit
            if (!capacityInput.value || parseInt(capacityInput.value, 10) < 1) {
                capacityInput.value = 4; // sensible default for Squad
            }
        }

        if (!occupiedWrapper.classList.contains('hidden')) {
            populateOccupiedOptions();
        }
    }

    function populateOccupiedOptions() {
        const cap = parseInt(capacityInput.value, 10) || 0;
        occupiedSelect.innerHTML = '';

        for (let i = 0; i <= cap; i++) {
            const label = i === 1 ? '1 occupant' : `${i} occupants`;
            const option = document.createElement('option');
            option.value = i;
            option.textContent = label;
            occupiedSelect.appendChild(option);
        }

        if (statusSelect.value === 'Occupied') {
            occupiedSelect.value = cap > 0 ? String(cap) : '0';
        }
    }

    function toggleOccupiedField() {
        if (statusSelect.value === 'Occupied') {
            occupiedWrapper.classList.remove('hidden');
            populateOccupiedOptions();
        } else {
            occupiedWrapper.classList.add('hidden');
            if (!occupiedSelect.querySelector('option[value="0"]')) {
                const opt = document.createElement('option');
                opt.value = '0';
                opt.textContent = '0 occupants';
                occupiedSelect.appendChild(opt);
            }
            occupiedSelect.value = '0';
        }
    }

    // Events
    roomType.addEventListener('change', applyCapacityRules);
    capacityInput.addEventListener('input', () => {
        if (!occupiedWrapper.classList.contains('hidden')) {
            populateOccupiedOptions();
        }
    });
    statusSelect.addEventListener('change', toggleOccupiedField);

    // Initial setup
    applyCapacityRules();
    toggleOccupiedField();
});
</script>

@endsection
