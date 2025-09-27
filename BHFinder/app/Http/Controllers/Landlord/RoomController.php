<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomPhoto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;

class RoomController extends Controller
{
    public function create(Request $request)
    {
        $type = $request->query('type');
        return view('landlord.rooms.create', compact('type'));
    }

    // ✅ Generic listing for a given type
    private function indexFor(string $type)
    {
        $rooms = Room::with('photos')
            ->where('user_id', Auth::id())
            ->where('type', $type)
            ->get();

        return view("landlord.$type", compact('rooms'));
    }

    public function indexSolo()  { return $this->indexFor('solo'); }
    public function indexDuo()   { return $this->indexFor('duo'); }
    public function indexSquad() { return $this->indexFor('squad'); }

    // ✅ Show all room types
    public function indexAllType()
    {
        $rooms = Room::with('photos')
            ->where('user_id', Auth::id())
            ->get();

        return view('landlord.alltype', compact('rooms'));
    }

    // -------------------- STORE --------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'photos'      => 'required|array|min:3',
            'photos.*'    => 'image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'type'        => 'required|string|in:solo,duo,squad,alltype',
        ]);

        DB::beginTransaction();
        try {
            $room = Room::create([
                'name'        => $validated['name'],
                'description' => $validated['description'],
                'location'    => $validated['location'],
                'price'       => $validated['price'],
                'type'        => $validated['type'],
                'user_id'     => Auth::id(),
            ]);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $file) {
                    $path = $file->store("rooms/{$room->id}", 'public');
                    $room->photos()->create(['path' => $path]);
                }
            }

            DB::commit();

            $redirectRoute = match ($room->type) {
                'duo'   => 'landlord.duo',
                'squad' => 'landlord.squad',
                'solo'  => 'landlord.solo',
                default => 'landlord.alltype',
            };

            return redirect()
                ->route($redirectRoute)
                ->with('success', 'Boardinghouse posted successfully.');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }

    // -------------------- EDIT --------------------
    public function edit($id)
    {
        $room = Room::with('photos')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('landlord.rooms.edit', compact('room'));
    }

    // -------------------- UPDATE --------------------
    public function update(Request $request, $id)
    {
        $room = Room::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'required|string',
            'location'        => 'required|string|max:255',
            'price'           => 'required|numeric|min:0',
            'photos.*'        => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'delete_photos'   => 'nullable|array',
            'delete_photos.*' => 'exists:room_photos,id',
        ]);

        DB::beginTransaction();
        try {
            // ✅ Update room details
            $room->update($request->only(['name', 'description', 'location', 'price']));

            // ✅ Delete selected photos
            if ($request->filled('delete_photos')) {
                foreach ($request->delete_photos as $photoId) {
                    $photo = $room->photos()->find($photoId);
                    if ($photo) {
                        Storage::disk('public')->delete($photo->path);
                        $photo->delete();
                    }
                }
            }

            // ✅ Add new photos
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $file) {
                    $path = $file->store("rooms/{$room->id}", 'public');
                    $room->photos()->create(['path' => $path]);
                }
            }

            DB::commit();

            // ✅ Redirect based on type
            $redirectRoute = match ($room->type) {
                'duo'   => 'landlord.duo',
                'squad' => 'landlord.squad',
                'solo'  => 'landlord.solo',
                default => 'landlord.alltype',
            };

            return redirect()
                ->route($redirectRoute)
                ->with('success', '✅ Boardinghouse updated successfully!');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['update_error' => 'Update failed: ' . $e->getMessage()]);
        }
    }

    // -------------------- DELETE PHOTO --------------------
    public function destroyPhoto($id)
    {
        $photo = RoomPhoto::findOrFail($id);

        // Only landlord who owns the room can delete
        if ($photo->room->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file from storage
        if ($photo->path && Storage::disk('public')->exists($photo->path)) {
            Storage::disk('public')->delete($photo->path);
        }

        $photo->delete();

        return back()->with('success', 'Photo deleted successfully.');
    }
// -------------------- Show own Room --------------------
    public function show($id)
{
    $room = Room::with(['photos', 'landlord'])
        ->where('user_id', Auth::id()) // landlord can only see their own room
        ->findOrFail($id);

    return view('landlord.rooms.show', compact('room'));
}


    // -------------------- DELETE ROOM --------------------
    public function destroy($id)
    {
        $room = Room::where('user_id', Auth::id())->findOrFail($id);

        DB::beginTransaction();
        try {
            // Delete all photos first
            foreach ($room->photos as $photo) {
                if ($photo->path && Storage::disk('public')->exists($photo->path)) {
                    Storage::disk('public')->delete($photo->path);
                }
                $photo->delete();
            }

            $type = $room->type; // store type before delete
            $room->delete();

            DB::commit();

            // ✅ Redirect back based on type
            $redirectRoute = match ($type) {
                'duo'   => 'landlord.duo',
                'squad' => 'landlord.squad',
                'solo'  => 'landlord.solo',
                default => 'landlord.alltype',
            };

            return redirect()->route($redirectRoute)
                ->with('success', 'Boardinghouse deleted successfully.');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }
}
