<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Rental;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'proof_of_payment' => 'nullable|image|max:2048'
        ]);

        $room = Room::findOrFail($request->room_id);
        if ($room->status !== 'AVAILABLE') {
            return redirect()->back()->with('error', 'Room is not available.');
        }

        $path = null;
        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('proofs', 'public');
        }

        Booking::create([
            'user_id' => $request->user()->id,
            'room_id' => $room->id,
            'start_date' => $request->start_date,
            'proof_of_payment' => $path,
            'status' => 'PENDING'
        ]);

        $room->update(['status' => 'BOOKED']);

        return redirect()->back()->with('success', 'Booking submitted. Please wait for admin approval.');
    }

    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'APPROVED']);
        
        // Create rental
        Rental::create([
            'user_id' => $booking->user_id,
            'room_id' => $booking->room_id,
            'start_rent' => $booking->start_date,
            'due_date' => Carbon::parse($booking->start_date)->addMonth(),
            'status' => 'ACTIVE'
        ]);

        $booking->room->update(['status' => 'OCCUPIED']);

        return redirect()->back()->with('success', 'Booking approved.');
    }

    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'REJECTED']);
        $booking->room->update(['status' => 'AVAILABLE']);
        return redirect()->back()->with('success', 'Booking rejected.');
    }

    public function index()
    {
        $bookings = Booking::with(['user', 'room.branch'])->orderBy('created_at', 'desc')->get();
        return view('admin.bookings.index', compact('bookings'));
    }
}
