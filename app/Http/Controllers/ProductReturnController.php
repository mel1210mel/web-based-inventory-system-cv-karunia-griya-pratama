<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ProductReturn;
use App\Models\Item;
use App\Models\User;

class ProductReturnController extends Controller
{
    // TAMPILKAN SEMUA RETUR (untuk admin)
    public function index(Request $request)
    {
        $query = ProductReturn::with(['item', 'supplierUser', 'customer']);

        if ($request->filled('kode_barang')) {
            $query->whereHas('item', function ($q) use ($request) {
                $q->where('kode_barang', $request->kode_barang);
            });
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('return_date', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        $returns = $query->latest()->get();
        $items = Item::orderBy('name')->get();
        $totalQuantity = $returns->sum('quantity');

        return view('returns.index', compact('returns', 'items', 'totalQuantity'));
    }

    // FORM TAMBAH RETUR (admin)
    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('returns.create', compact('items'));
    }

    // SIMPAN RETUR OLEH ADMIN
    public function store(Request $request)
    {
        $request->validate([
            'item_id'     => 'required|exists:items,id',
            'quantity'    => 'required|integer|min:1',
            'reason'      => 'required|string|max:255',
            'return_date' => 'required|date',
        ]);

        $item = Item::with('supplierUser')->findOrFail($request->item_id);

        ProductReturn::create([
            'item_id'          => $item->id,
            'quantity'         => $request->quantity,
            'reason'           => $request->reason,
            'return_date'      => $request->return_date,
            'supplier_user_id' => $item->supplier_user_id, // Ambil dari item
            'customer_id'      => null,
        ]);

        return redirect()->route('returns.index')->with('success', 'Retur barang berhasil ditambahkan.');
    }

    // TAMPIL DETAIL RETUR
    public function show($id)
    {
        $productReturn = ProductReturn::with(['item', 'supplierUser', 'customer'])->findOrFail($id);
        return view('returns.show', compact('productReturn'));
    }

    // FORM EDIT RETUR
    public function edit(ProductReturn $productReturn)
    {
        $items = Item::orderBy('name')->get();
        return view('returns.edit', compact('productReturn', 'items'));
    }

    // UPDATE RETUR
    public function update(Request $request, ProductReturn $productReturn)
    {
        $request->validate([
            'item_id'     => 'required|exists:items,id',
            'quantity'    => 'required|integer|min:1',
            'reason'      => 'required|string|max:255',
            'return_date' => 'required|date',
        ]);

        $item = Item::with('supplierUser')->findOrFail($request->item_id);

        $productReturn->update([
            'item_id'          => $item->id,
            'quantity'         => $request->quantity,
            'reason'           => $request->reason,
            'return_date'      => $request->return_date,
            'supplier_user_id' => $item->supplier_user_id,
        ]);

        return redirect()->route('returns.index')->with('success', 'Data retur berhasil diperbarui.');
    }

    // HAPUS RETUR
    public function destroy(ProductReturn $productReturn)
    {
        $productReturn->delete();
        return redirect()->route('returns.index')->with('success', 'Data retur berhasil dihapus.');
    }

    // TAMPILKAN RETUR UNTUK SUPPLIER
    public function supplierReturns()
    {
        $supplierId = Auth::id();

        $returns = ProductReturn::with('item')
            ->where('supplier_user_id', $supplierId)
            ->latest('return_date')
            ->get();

        return view('supplier.returns.index', compact('returns'));
    }

    // FORM RETUR CUSTOMER
    public function createByCustomer()
    {
        $items = Item::orderBy('name')->get();
        return view('returns.customer_create', compact('items'));
    }

    // SIMPAN RETUR CUSTOMER
    public function storeByCustomer(Request $request)
    {
        $request->validate([
            'item_id'     => 'required|exists:items,id',
            'quantity'    => 'required|integer|min:1',
            'reason'      => 'required|string|max:255',
            'return_date' => 'required|date',
        ]);

        ProductReturn::create([
            'item_id'          => $request->item_id,
            'quantity'         => $request->quantity,
            'reason'           => $request->reason,
            'return_date'      => $request->return_date,
            'supplier_user_id' => null,
            'customer_id'      => auth()->id(),
        ]);

        return redirect()->route('customer.dashboard')->with('success', 'Retur barang berhasil dikirim.');
    }
}
