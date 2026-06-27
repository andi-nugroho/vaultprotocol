<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = \App\Models\Complaint::with(['user', 'room.branch'])->orderBy('created_at', 'desc')->get();
        return view('admin.complaints.index', compact('complaints'));
    }
}
