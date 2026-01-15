<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\ProductReturn;
use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::all(); // Untuk dropdown
        $stokBarang = [];

        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;
        $kodeBarang = $request->kode_barang;

        // Filter item berdasarkan kode_barang (jika ada)
        $filteredItems = $kodeBarang
            ? $items->where('kode_barang', $kodeBarang)
            : $items;

        foreach ($filteredItems as $item) {
            // ✅ Ganti barang_id menjadi item_id
            $stockInQuery = StockIn::where('item_id', $item->id);
            $stockOutQuery = StockOut::where('item_id', $item->id);
            $returnQuery = ProductReturn::where('item_id', $item->id);

            // Filter tanggal jika diisi
            if ($tanggalAwal && $tanggalAkhir) {
                $stockInQuery->whereBetween('tanggal_masuk', [$tanggalAwal, $tanggalAkhir]);
                $stockOutQuery->whereBetween('tanggal_keluar', [$tanggalAwal, $tanggalAkhir]);
                $returnQuery->whereBetween('return_date', [$tanggalAwal, $tanggalAkhir]);
            }

            // Hitung total
            $totalMasuk  = $stockInQuery->sum('quantity');
            $totalKeluar = $stockOutQuery->sum('quantity');
            $totalRetur  = $returnQuery->sum('quantity');

            $stokAkhir = $totalMasuk - $totalKeluar + $totalRetur;
            $peringatan = $stokAkhir <= $item->stok_minimum;

            $stokBarang[] = [
                'kode_barang' => $item->kode_barang,
                'nama_barang' => $item->name,
                'unit'        => $item->unit,
                'harga'       => $item->price,
                'stok_masuk'  => $totalMasuk,
                'stok_keluar' => $totalKeluar,
                'stok_retur'  => $totalRetur,
                'stok_akhir'  => $stokAkhir,
                'peringatan'  => $peringatan,
            ];
        }

        return view('laporan.index', compact('stokBarang', 'items', 'tanggalAwal', 'tanggalAkhir', 'kodeBarang'));
    }

    public function print()
    {
        $items = Item::all();
        $stokBarang = [];

        foreach ($items as $item) {
            // ✅ Ganti barang_id menjadi item_id
            $totalMasuk  = StockIn::where('item_id', $item->id)->sum('quantity');
            $totalKeluar = StockOut::where('item_id', $item->id)->sum('quantity');
            $totalRetur  = ProductReturn::where('item_id', $item->id)->sum('quantity');

            $stokAkhir = $totalMasuk - $totalKeluar + $totalRetur;
            $peringatan = $stokAkhir <= $item->stok_minimum;

            $stokBarang[] = [
                'kode_barang' => $item->kode_barang,
                'nama_barang' => $item->name,
                'unit'        => $item->unit,
                'harga'       => $item->price,
                'stok_masuk'  => $totalMasuk,
                'stok_keluar' => $totalKeluar,
                'stok_retur'  => $totalRetur,
                'stok_akhir'  => $stokAkhir,
                'peringatan'  => $peringatan,
            ];
        }

        $pdf = PDF::loadView('laporan.pdf', compact('stokBarang'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-stok-barang.pdf');
    }
}
