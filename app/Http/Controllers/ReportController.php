<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $income = \App\Models\Invoice::where('status', 'PAID')->sum('amount');
        $expense = \App\Models\Expense::sum('amount');
        $profit = $income - $expense;

        // Mendapatkan data 6 bulan terakhir untuk chart (Dummy format, real calculation if needed)
        $chartData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            'income' => [0, 0, 0, 0, 0, $income],
            'expense' => [0, 0, 0, 0, 0, $expense],
        ];

        return view('admin.reports.index', compact('income', 'expense', 'profit', 'chartData'));
    }
}
