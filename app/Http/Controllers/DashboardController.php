<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal  = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        // Barang masuk
        $stockInQuery = StockIn::query();
        if ($tanggalAwal && $tanggalAkhir) {
            $stockInQuery->whereBetween('tanggal_masuk', [$tanggalAwal, $tanggalAkhir]);
        }
        $totalStockIn = $stockInQuery->sum('quantity');

        // Barang keluar
        $stockOutQuery = StockOut::query();
        if ($tanggalAwal && $tanggalAkhir) {
            $stockOutQuery->whereBetween('tanggal_keluar', [$tanggalAwal, $tanggalAkhir]);
        }
        $totalStockOut = $stockOutQuery->sum('quantity');

        // Total barang keseluruhan = masuk + keluar
        $totalBarangKeseluruhan = $totalStockIn + $totalStockOut;

        // Grafik barang keluar (Bar Chart)
        $revenueQuery = StockOut::selectRaw('DATE(tanggal_keluar) as date, SUM(quantity) as total')
            ->when($tanggalAwal && $tanggalAkhir, function ($q) use ($tanggalAwal, $tanggalAkhir) {
                $q->whereBetween('tanggal_keluar', [$tanggalAwal, $tanggalAkhir]);
            })
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $revenueLabels = $revenueQuery->pluck('date')->map(fn($date) => Carbon::parse($date)->format('d M'));
        $revenueData   = $revenueQuery->pluck('total');

        // Grafik barang masuk (Line Chart)
        $emailQuery = StockIn::selectRaw('DATE(tanggal_masuk) as date, SUM(quantity) as total')
            ->when($tanggalAwal && $tanggalAkhir, function ($q) use ($tanggalAwal, $tanggalAkhir) {
                $q->whereBetween('tanggal_masuk', [$tanggalAwal, $tanggalAkhir]);
            })
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $emailLabels = $emailQuery->pluck('date')->map(fn($date) => Carbon::parse($date)->format('d M'));
        $emailData   = $emailQuery->pluck('total');

        return view('dashboard', compact(
            'totalBarangKeseluruhan',
            'totalStockIn',
            'totalStockOut',
            'revenueLabels',
            'revenueData',
            'emailLabels',
            'emailData',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }
}
