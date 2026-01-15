<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::all();
        $query = StockIn::with(['item', 'supplier', 'supplierUser']);

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_masuk', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $stockIns = $query->latest()->get();
        $totalJumlah = $stockIns->sum('quantity');

        // Ambil semua PO yang masih pending (belum ditanggapi supplier)
        $pendingPOs = PurchaseOrder::with(['items.item', 'supplier'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('stock_in.index', compact('stockIns', 'items', 'totalJumlah', 'pendingPOs'));
    }

    public function create()
    {
        $items = Item::all();

        if (Auth::user()->role === 'supplier') {
            return view('supplier.stockin_form', compact('items'));
        }

        $suppliers = Supplier::all();
        return view('stock_in.create', compact('items', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            if (Auth::user()->role === 'supplier') {
                StockIn::create([
                    'item_id' => $request->item_id,
                    'supplier_user_id' => Auth::id(),
                    'quantity' => $request->quantity,
                    'tanggal_masuk' => $request->tanggal_masuk,
                    'status' => 'pending',
                ]);
            } else {
                StockIn::create([
                    'item_id' => $request->item_id,
                    'supplier_id' => $request->supplier_id ?? null,
                    'quantity' => $request->quantity,
                    'tanggal_masuk' => $request->tanggal_masuk,
                    'status' => 'approved',
                ]);

                Item::findOrFail($request->item_id)->increment('stok', $request->quantity);
            }
        });

        return redirect()->route(
            Auth::user()->role === 'supplier' ? 'supplier.dashboard' : 'stock-in.index'
        )->with('success', 'Barang masuk berhasil disimpan.');
    }

    public function storeMultiple(Request $request)
    {
        // Karena admin menginput PO (bukan langsung barang masuk), maka tidak perlu tanggal_masuk
        $request->validate([
            'supplier_user_id' => 'required|exists:users,id',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // Buat PO dulu
            $po = PurchaseOrder::create([
                'supplier_user_id' => $request->supplier_user_id,
                'status' => 'pending',
            ]);

            // Tambahkan item PO
            foreach ($request->items as $item) {
                $po->items()->create([
                    'item_id' => $item['item_id'],
                    'quantity' => $item['quantity'],
                ]);
            }
        });

        return redirect()->route('stock-in.index')->with('success', 'Purchase Order berhasil dibuat dan dikirim ke supplier.');
    }

    public function show($id)
    {
        $stockIn = StockIn::with(['item', 'supplier', 'supplierUser'])->findOrFail($id);
        return view('stock_in.show', compact('stockIn'));
    }

    public function edit($id)
    {
        $stockIn = StockIn::findOrFail($id);
        $items = Item::all();
        $suppliers = Supplier::all();

        return view('stock_in.edit', compact('stockIn', 'items', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'quantity' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $id) {
            $stockIn = StockIn::findOrFail($id);

            // Kurangi stok lama jika status approved
            if ($stockIn->status === 'approved') {
                Item::findOrFail($stockIn->item_id)->decrement('stok', $stockIn->quantity);
            }

            $stockIn->update([
                'item_id' => $request->item_id,
                'supplier_id' => $request->supplier_id,
                'quantity' => $request->quantity,
                'tanggal_masuk' => $request->tanggal_masuk,
            ]);

            // Tambah stok baru jika status approved
            if ($stockIn->status === 'approved') {
                Item::findOrFail($request->item_id)->increment('stok', $request->quantity);
            }
        });

        return redirect()->route('stock-in.index')->with('success', 'Barang masuk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $stockIn = StockIn::findOrFail($id);

            if ($stockIn->status === 'approved') {
                Item::findOrFail($stockIn->item_id)->decrement('stok', $stockIn->quantity);
            }

            $stockIn->delete();
        });

        return redirect()->route('stock-in.index')->with('success', 'Barang masuk berhasil dihapus.');
    }

    public function approve($id)
    {
        $stock = StockIn::findOrFail($id);

        if ($stock->status === 'approved') {
            return redirect()->back()->with('info', 'Permintaan sudah disetujui.');
        }

        $stock->status = 'approved';
        $stock->save();

        $stock->item->increment('stok', $stock->quantity);

        return redirect()->back()->with('success', 'Permintaan barang berhasil disetujui.');
    }
}
