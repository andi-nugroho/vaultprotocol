<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = \App\Models\Expense::with('branch')->orderBy('expense_date', 'desc')->get();
        return view('admin.expenses.index', compact('expenses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric',
            'expense_date' => 'required|date'
        ]);

        Expense::create($request->all());

        return redirect()->back()->with('success', 'Expense recorded.');
    }
}
