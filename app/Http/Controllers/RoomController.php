<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = \App\Models\Room::with('branch')->orderBy('branch_id')->orderBy('floor')->orderBy('room_number')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|string',
            'type' => 'required|in:STANDARD,DELUXE,SUITE',
            'price_per_month' => 'required|numeric',
            'facilities' => 'nullable|string',
        ]);

        $data = $request->all();
        // Convert comma-separated string to array
        if (!empty($data['facilities'])) {
            $data['facilities'] = array_map('trim', explode(',', $data['facilities']));
        } else {
            $data['facilities'] = [];
        }
        $data['status'] = 'AVAILABLE';

        Room::create($data);

        return redirect()->back()->with('success', 'Room added successfully.');
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required|string',
            'type' => 'required|in:STANDARD,DELUXE,SUITE',
            'price_per_month' => 'required|numeric',
            'status' => 'required|in:AVAILABLE,BOOKED,OCCUPIED',
            'facilities' => 'nullable|string',
        ]);

        $data = $request->all();
        if (!empty($data['facilities']) && is_string($data['facilities'])) {
            $data['facilities'] = array_map('trim', explode(',', $data['facilities']));
        }

        $room->update($data);

        return redirect()->back()->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->back()->with('success', 'Room deleted successfully.');
    }
}
