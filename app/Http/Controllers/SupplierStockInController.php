<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierStockInController extends Controller
{
    /* ---------- FORM INPUT BARANG ---------- */
    public function create()
    {
        $items = Item::all();
        return view('supplier.input-barang', compact('items'));
    }

    /* ---------- SIMPAN PERMINTAAN ---------- */
    public function store(Request $request)
    {
        $request->validate([
            'item_id'        => 'required|exists:items,id',
            'quantity'       => 'required|integer|min:1',
            'tanggal_masuk'  => 'required|date',
        ]);

        StockIn::create([
            'item_id'          => $request->item_id,
            'supplier_user_id' => Auth::id(),
            'quantity'         => $request->quantity,
            'tanggal_masuk'    => $request->tanggal_masuk,
            'status'           => 'pending',
        ]);

        return redirect()->route('supplier.dashboard')
                         ->with('success', 'Permintaan berhasil dikirim, menunggu persetujuan admin.');
    }

    /* ---------- DASHBOARD SUPPLIER ---------- */
    public function dashboard()
    {
        $stockIns = StockIn::with('item')
                    ->where('supplier_user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('supplier.dashboard', compact('stockIns'));
    }
}
