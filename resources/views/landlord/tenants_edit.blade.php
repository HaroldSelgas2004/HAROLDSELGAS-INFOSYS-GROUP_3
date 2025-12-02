@extends('layouts.landlord')

@section('title', 'Edit Tenant')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-900">Edit Tenant</h2>
        <a href="{{ route('landlord.tenants') }}" class="text-sm text-gray-500 hover:underline">← Back to tenants</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('landlord.tenants.update', $tenant) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $tenant->user->name) }}" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $tenant->user->email) }}" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $tenant->user->phone) }}" class="w-full px-4 py-2 border rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Room</label>
                <select name="room_id" class="w-full px-4 py-2 border rounded-lg">
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" 
                            {{ old('room_id', $tenant->room_id) == $room->id ? 'selected' : '' }}>
                            Room {{ $room->room_number }} (capacity {{ $room->capacity }}, occupied {{ $room->occupied }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Rent</label>
                    <input type="number" step="0.01" name="monthly_rent" 
                           value="{{ old('monthly_rent', $tenant->monthly_rent) }}" 
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Move-in Date</label>
                    <input type="date" name="move_in_date" 
                           value="{{ old('move_in_date', optional($tenant->move_in_date)->format('Y-m-d')) }}" 
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                <select name="payment_status" class="w-full px-4 py-2 border rounded-lg">
                    @foreach(['Paid', 'Pending',] as $status)
                        <option value="{{ $status }}" 
                            {{ old('payment_status', $tenant->payment_status) === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('notes', $tenant->notes) }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('landlord.tenants') }}" class="px-4 py-2 border rounded-lg">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Save Changes
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
