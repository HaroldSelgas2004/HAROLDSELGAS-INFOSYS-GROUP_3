<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomPhoto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function create(Request $request)
    {
        // Accept optional ?type=solo|dou|squad
        $type = $request->query('type');
        return view('landlord.rooms.create', compact('type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'photos' => 'required|array|min:3',
            'photos.*' => 'file|image|mimes:jpeg,jpg,png,gif,webp|max:5120', // 5MB each
            'type' => 'nullable|in:solo,dou,squad',
        ], [
            'photos.min' => 'Please upload at least 3 photos.'
        ]);

        // Create room
        $room = Room::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'price' => $validated['price'],
            'type' => $validated['type'] ?? null,
            'user_id' => Auth::id(),
        ]);

        // Store photos
        foreach ($request->file('photos') as $file) {
            $path = $file->store("rooms/{$room->id}", 'public');
            RoomPhoto::create([
                'room_id' => $room->id,
                'filename' => $path,
            ]);
        }

        return redirect()->route('landlord.room.create')->with('success', 'Boardinghouse posted successfully.');
    }
}
