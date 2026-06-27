<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Rental;
use App\Models\Expense;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->role === 'ADMIN') {
            $rooms = Room::with('rentals')->get();
            $pendingBookings = Booking::with('user', 'room')->where('status', 'PENDING')->get();
            $tenants = \App\Models\User::where('role', 'TENANT')->get();
            
            // Laporan Keuangan sederhana
            $totalIncome = Rental::where('rentals.status', 'ACTIVE')->join('rooms', 'rentals.room_id', '=', 'rooms.id')->sum('rooms.price_per_month');
            $totalExpense = Expense::whereMonth('expense_date', date('m'))->sum('amount');
            $netIncome = $totalIncome - $totalExpense;
            
            return view('dashboard.admin', compact('rooms', 'pendingBookings', 'totalIncome', 'totalExpense', 'netIncome', 'tenants'));
        } else {
            $rooms = Room::where('status', 'AVAILABLE')->get();
            $myBookings = Booking::with('room')->where('user_id', $user->id)->get();
            $myRentals = Rental::with('room')->where('user_id', $user->id)->get();
            
            return view('dashboard.tenant', compact('rooms', 'myBookings', 'myRentals'));
        }
    }
}
