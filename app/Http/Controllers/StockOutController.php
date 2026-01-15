<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    public function __construct()
    {
        $this->middleware('checkrole:admin,customer')->only(['create', 'store']);
        $this->middleware('checkrole:admin')->except(['create', 'store']);
    }

    public function index(Request $request)
    {
        $query = StockOut::with('item')->latest();

        if ($request->filled('kode_barang')) {
            $query->whereHas('item', fn ($q) =>
                $q->where('kode_barang', $request->kode_barang)
            );
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_keluar', [
                $request->tanggal_awal, $request->tanggal_akhir
            ]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $stockouts = $query->get();
        $items = Item::orderBy('name')->get();
        $totalQuantity = $stockouts->where('status', 'approved')->sum('quantity');

        return view('stock_out.index', compact('stockouts', 'items', 'totalQuantity'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('stock_out.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_name'     => 'required|string|max:100',
            'tanggal_keluar'    => 'required|date',
            'items'             => 'required|array|min:1',
            'items.*.item_id'   => 'required|exists:items,id',
            'items.*.quantity'  => 'required|integer|min:1',
        ]);

        $status = Auth::user()->role === 'customer' ? 'pending' : 'approved';

        DB::beginTransaction();
        try {
            foreach ($request->items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);

                // Jika status approved, pastikan stok mencukupi
                if ($status === 'approved' && $item->stok < $itemData['quantity']) {
                    throw new \Exception("Stok tidak mencukupi untuk barang: {$item->name}");
                }

                // Simpan ke tabel stock_out
                StockOut::create([
                    'item_id'        => $item->id,
                    'receiver_name'  => $request->receiver_name,
                    'quantity'       => $itemData['quantity'],
                    'tanggal_keluar' => $request->tanggal_keluar,
                    'status'         => $status,
                    'customer_id'    => Auth::user()->role === 'customer' ? Auth::id() : null,
                ]);

                // Jika admin, langsung kurangi stok
                if ($status === 'approved') {
                    $item->decrement('stok', $itemData['quantity']);
                }
            }

            DB::commit();

            return redirect()->route(
                Auth::user()->role === 'customer' ? 'customer.dashboard' : 'stock-out.index'
            )->with('success', 'Semua permintaan barang keluar berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }


    public function show($id)
    {
        $stockOut = StockOut::with('item')->findOrFail($id);
        return view('stock_out.show', compact('stockOut'));
    }

    public function edit($id)
    {
        $stockOut = StockOut::findOrFail($id);
        $items = Item::orderBy('name')->get();
        return view('stock_out.edit', compact('stockOut', 'items'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'receiver_name' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $stockOut = StockOut::findOrFail($id);
            $oldItem = Item::findOrFail($stockOut->item_id);

            if ($stockOut->status === 'approved') {
                $oldItem->increment('stok', $stockOut->quantity);
            }

            $stockOut->update($request->only(['item_id', 'receiver_name', 'quantity', 'tanggal_keluar']));

            if ($stockOut->status === 'approved') {
                $newItem = Item::findOrFail($request->item_id);

                if ($newItem->stok < $request->quantity) {
                    throw new \Exception("Stok tidak mencukupi.");
                }

                $newItem->decrement('stok', $request->quantity);
            }

            DB::commit();
            return redirect()->route('stock-out.index')
                             ->with('success', 'Barang keluar berhasil diperbarui.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $stockOut = StockOut::findOrFail($id);
            $item = Item::findOrFail($stockOut->item_id);

            if ($stockOut->status === 'approved') {
                $item->increment('stok', $stockOut->quantity);
            }

            $stockOut->delete();

            DB::commit();
            return redirect()->route('stock-out.index')
                             ->with('success', 'Barang keluar berhasil dihapus.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function approve($id)
    {
        $stock = StockOut::with('item')->findOrFail($id);

        if ($stock->status === 'approved') {
            return back()->with('info', 'Permintaan sudah disetujui.');
        }

        if ($stock->item->stok < $stock->quantity) {
            return back()->withErrors(['error' => 'Stok tidak mencukupi untuk menyetujui permintaan ini.']);
        }

        $stock->status = 'approved';
        $stock->save();

        $stock->item->decrement('stok', $stock->quantity);

        return back()->with('success', 'Permintaan berhasil disetujui dan stok telah diperbarui.');
    }
}
