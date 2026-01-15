<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $customerId = Auth::id();
        $stockouts = StockOut::with('item')
            ->where('customer_id', $customerId)
            ->latest()
            ->get();

        return view('customer.dashboard', compact('stockouts'));
    }
}
