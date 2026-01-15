<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    /**
     * Menampilkan semua Purchase Order (admin).
     */
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with(['supplier', 'items.item'])
            ->latest()
            ->get();

        return view('purchase_orders.index', compact('purchaseOrders'));
    }

    /**
     * Menampilkan PO yang ditujukan ke supplier login.
     */
    public function supplierIndex()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $purchaseOrders = PurchaseOrder::with('items.item')
            ->where('supplier_user_id', auth()->id())
            ->latest()
            ->get();

        return view('supplier.po.index', compact('purchaseOrders'));
    }

    /**
     * Form input PO oleh admin.
     */
    public function create()
    {
        $suppliers = User::where('role', 'supplier')->get();
        $items = Item::all();

        return view('purchase_orders.create', compact('suppliers', 'items'));
    }

    /**
     * Simpan PO baru dari admin ke supplier.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_user_id' => 'required|exists:users,id',
            'items.*.item_id'   => 'required|exists:items,id',
            'items.*.quantity'  => 'required|numeric|min:1',
        ]);

        try {
            $order = PurchaseOrder::create([
                'supplier_user_id' => $request->supplier_user_id,
                'status' => 'pending', // Default status
            ]);

            foreach ($request->items as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $order->id,
                    'item_id'           => $item['item_id'],
                    'quantity'          => $item['quantity'],
                ]);
            }

            return redirect()->route('purchase-orders.index')
                ->with('success', 'Purchase Order berhasil dibuat dan dikirim ke supplier.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan PO: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan detail Purchase Order.
     */
    public function show($id)
    {
        $order = PurchaseOrder::with(['supplier', 'items.item'])->findOrFail($id);

        return view('purchase_orders.show', compact('order'));
    }
}
