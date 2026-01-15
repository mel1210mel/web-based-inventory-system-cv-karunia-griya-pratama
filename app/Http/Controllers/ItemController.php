<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Tampilkan semua barang
    public function index()
    {
        $items = Item::all();
        return view('items.index', compact('items'));
    }

    // Form tambah barang baru
    public function create()
    {
        return view('items.create');
    }

    // Simpan data barang baru (stok mulai 0, kode_barang otomatis)
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string',
            'unit'   => 'required|string',
            'weight' => 'required|numeric|min:0',
            'price'  => 'required|numeric|min:0',
        ]);

        // Generate kode barang otomatis: BRG-0001, BRG-0002, dst.
        $lastId = Item::max('id') + 1;
        $kode_barang = 'BRG-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

        Item::create([
            'kode_barang' => $kode_barang,
            'name'        => $request->name,
            'unit'        => $request->unit,
            'weight'      => $request->weight,
            'price'       => $request->price,
            'stok'        => 0,
        ]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    // Form edit barang
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    // Update data barang (tidak mengubah stok, kode_barang tidak boleh duplikat)
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'kode_barang' => 'required|string|unique:items,kode_barang,' . $item->id,
            'name'        => 'required|string',
            'unit'        => 'required|string',
            'weight'      => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        $item->update([
            'kode_barang' => $request->kode_barang,
            'name'        => $request->name,
            'unit'        => $request->unit,
            'weight'      => $request->weight,
            'price'       => $request->price,
        ]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui.');
    }

    // Hapus barang
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }

    // Tampilkan detail barang
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }
}
