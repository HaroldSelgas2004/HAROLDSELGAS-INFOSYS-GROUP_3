@extends('layouts.landlord')

@section('title', 'Edit Room')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Edit Room {{ $room->room_number }}
            </h2>
            <p class="text-gray-600 mt-1">Update allowed room details</p>
        </div>

        <a href="{{ route('landlord.rooms') }}"
           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
            Back to Rooms
        </a>
    </div>

    <!-- Edit Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('landlord.rooms.update', $room) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                
                {{-- Room Number (Editable) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Number</label>
                    <input type="text" name="room_number"
                        value="{{ old('room_number', $room->room_number) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                {{-- Room Type (Editable) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Type</label>
                    <select name="type" id="roomType"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="Solo"  {{ old('type', $room->type) === 'Solo' ? 'selected' : '' }}>Solo</option>
                        <option value="Duo"   {{ old('type', $room->type) === 'Duo' ? 'selected' : '' }}>Duo</option>
                        <option value="Squad" {{ old('type', $room->type) === 'Squad' ? 'selected' : '' }}>Squad</option>
                    </select>
                </div>

                {{-- Floor (Read Only – cannot change) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Floor</label>
                    <input type="number" name="floor"
                        value="{{ $room->floor }}"
                        readonly
                        class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-600">
                </div>

                {{-- Capacity (auto-locked for Solo/Duo, free for Squad) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                    <input type="number" name="capacity" id="capacityInput"
                        min="1"
                        value="{{ old('capacity', $room->capacity) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">
                    </p>
                </div>

                {{-- Monthly Rent (Editable) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Rent</label>
                    <input type="number" name="rent" step="0.01" min="0"
                        value="{{ old('rent', $room->rent) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                {{-- Status (Read Only or changeable? keeping readonly as before) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <input type="text" value="{{ $room->status }}" readonly
                        class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-600">
                </div>
            </div>

            {{-- Description (Editable) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description', $room->description) }}</textarea>
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('landlord.rooms') }}"
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Save Changes
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const typeSelect     = document.getElementById('roomType');
    const capacityInput  = document.getElementById('capacityInput');

    function enforceCapacity() {
        const type = typeSelect.value;

        if (type === 'Solo') {
            capacityInput.value = 1;
            capacityInput.readOnly = true;
        } else if (type === 'Duo') {
            capacityInput.value = 2;
            capacityInput.readOnly = true;
        } else {
            // Squad: user can freely change
            capacityInput.readOnly = false;
            if (!capacityInput.value || parseInt(capacityInput.value, 10) < 1) {
                capacityInput.value = 3; // optional default for Squad
            }
        }
    }

    typeSelect.addEventListener('change', enforceCapacity);

    // initial run on load
    enforceCapacity();
});
</script>
@endsection
