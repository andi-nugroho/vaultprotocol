<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = \App\Models\Invoice::with(['rental.user', 'rental.room'])->orderBy('due_date', 'asc')->get();
        return view('admin.invoices.index', compact('invoices'));
    }
}
