<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function solo(Request $request)
    {
        $rooms = Room::with(['photos', 'landlord'])
            ->where('type', 'solo')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
            })
            ->when($request->sort, function ($query, $sort) {
                if ($sort === 'price_low') {
                    $query->orderBy('price', 'asc');
                } elseif ($sort === 'price_high') {
                    $query->orderBy('price', 'desc');
                }
            })
            ->paginate(9);

        return view('student.solo', compact('rooms'));
    }

    public function duo(Request $request)
    {
        $rooms = Room::with(['photos', 'landlord'])
            ->where('type', 'duo')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
            })
            ->when($request->sort, function ($query, $sort) {
                if ($sort === 'price_low') {
                    $query->orderBy('price', 'asc');
                } elseif ($sort === 'price_high') {
                    $query->orderBy('price', 'desc');
                }
            })
            ->paginate(9);

        return view('student.duo', compact('rooms'));
    }

    public function squad(Request $request)
    {
        $rooms = Room::with(['photos', 'landlord'])
            ->where('type', 'squad')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
            })
            ->when($request->sort, function ($query, $sort) {
                if ($sort === 'price_low') {
                    $query->orderBy('price', 'asc');
                } elseif ($sort === 'price_high') {
                    $query->orderBy('price', 'desc');
                }
            })
            ->paginate(9);

        return view('student.squad', compact('rooms'));
    }

    public function alltype(Request $request)
    {
        $rooms = Room::with(['photos', 'landlord'])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
            })
            ->when($request->sort, function ($query, $sort) {
                if ($sort === 'price_low') {
                    $query->orderBy('price', 'asc');
                } elseif ($sort === 'price_high') {
                    $query->orderBy('price', 'desc');
                }
            })
            ->paginate(12);

        return view('student.alltype', compact('rooms'));
    }

    /**
     * Show the full details of a single room.
     */
    public function show(Room $room)
    {
        // Load photos and landlord relationship
        $room->load(['photos', 'landlord']);

        return view('student.rooms.show', compact('room'));
    }
}