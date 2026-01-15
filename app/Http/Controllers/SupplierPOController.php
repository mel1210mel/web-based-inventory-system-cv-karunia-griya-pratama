<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierPOController extends Controller
{
    public function index()
    {
        // ✅ Ubah variabel dari $orders menjadi $purchaseOrders
        $purchaseOrders = PurchaseOrder::with('items.item')
            ->where('supplier_user_id', Auth::id())
            ->latest()
            ->get();

        return view('supplier.po.index', compact('purchaseOrders'));
    }

    public function respond($id)
    {
        $order = PurchaseOrder::with('items.item')
            ->where('supplier_user_id', Auth::id())
            ->findOrFail($id);

        return view('supplier.po.respond', compact('order'));
    }

    public function store(Request $request, $id)
    {
        $order = PurchaseOrder::with('items')->findOrFail($id);

        foreach ($order->items as $poItem) {
            StockIn::create([
                'item_id' => $poItem->item_id,
                'quantity' => $poItem->quantity,
                'tanggal_masuk' => now(),
                'supplier_user_id' => Auth::id(),
                'status' => 'pending',
            ]);
        }

        $order->update(['status' => 'responded']);

        return redirect()->route('supplier.po.index')
            ->with('success', 'PO telah ditanggapi dan barang akan dikirim.');
    }
}
