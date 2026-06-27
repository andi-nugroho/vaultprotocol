<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = \App\Models\Branch::withCount('rooms')->get();
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'manager_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'electricity_rate' => 'nullable|numeric|min:0',
            'water_rate' => 'nullable|numeric|min:0',
        ]);

        \App\Models\Branch::create($validated);

        return redirect()->route('branches.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function show(\App\Models\Branch $branch)
    {
        $branch->load('rooms');
        return view('admin.branches.show', compact('branch'));
    }

    public function destroy(\App\Models\Branch $branch)
    {
        if ($branch->rooms()->count() > 0) {
            return redirect()->route('branches.index')->with('error', 'Cabang tidak dapat dihapus karena masih memiliki kamar.');
        }

        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'Cabang berhasil dihapus.');
    }
}
