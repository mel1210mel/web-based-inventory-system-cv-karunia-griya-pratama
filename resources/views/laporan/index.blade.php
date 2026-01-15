@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0 fw-bold">Laporan Stok Barang</h2>
        <a href="{{ route('reports.print') }}" class="btn btn-danger btn-lg">Cetak PDF</a>
    </div>

    <!-- Filter Form (Hanya Kode Barang) -->
    <form method="GET" class="row mb-3">
        <div class="col-md-4">
            <label for="kode_barang" class="form-label">Kode Barang</label>
            <select name="kode_barang" class="form-control">
                <option value="">Semua Barang</option>
                @foreach($items as $item)
                    <option value="{{ $item->kode_barang }}" {{ request('kode_barang') == $item->kode_barang ? 'selected' : '' }}>
                        {{ $item->kode_barang }} - {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">Filter</button>
        </div>
    </form>

    <!-- Peringatan jika ada stok menipis -->
    @if(collect($stokBarang)->where('peringatan', true)->count())
        <div class="alert alert-warning">
            <strong>Perhatian:</strong> Beberapa barang stoknya hampir habis. Segera lakukan pengadaan ulang!
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Satuan</th>
                        <th>Stok Masuk</th>
                        <th>Stok Keluar</th>
                        <th>Barang Retur</th>
                        <th>Stok Akhir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokBarang as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['kode_barang'] }}</td>
                        <td>{{ $item['nama_barang'] }}</td>
                        <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                        <td>{{ $item['unit'] }}</td>
                        <td>{{ $item['stok_masuk'] }}</td>
                        <td>{{ $item['stok_keluar'] }}</td>
                        <td>{{ $item['stok_retur'] }}</td>
                        <td>{{ $item['stok_akhir'] }}</td>
                        <td>
                            @if($item['peringatan'])
                                <span class="badge bg-danger">Stok Menipis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="fw-bold table-secondary">
                    <tr>
                        <td colspan="5" class="text-end">Total</td>
                        <td>{{ collect($stokBarang)->sum('stok_masuk') }}</td>
                        <td>{{ collect($stokBarang)->sum('stok_keluar') }}</td>
                        <td>{{ collect($stokBarang)->sum('stok_retur') }}</td>
                        <td>{{ collect($stokBarang)->sum('stok_akhir') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
