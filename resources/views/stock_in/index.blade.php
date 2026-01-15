@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Barang Masuk</h2>
    <a href="{{ route('stock-in.create') }}" class="btn btn-primary mb-3">Tambah Barang Masuk</a>

    {{-- Form Filter --}}
    <form method="GET" action="{{ route('stock-in.index') }}" class="row mb-3">
        <div class="col-md-3">
            <label for="item_id" class="form-label">Kode Barang</label>
            <select name="item_id" id="item_id" class="form-control">
                <option value="">-- Semua Barang --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->kode_barang }} - {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
        </div>
        <div class="col-md-2">
            <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
        </div>
        <div class="col-md-2">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="">-- Semua Status --</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">Filter</button>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Supplier</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Tanggal Masuk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Data StockIn --}}
                    @foreach ($stockIns as $stock)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $stock->item->kode_barang ?? '-' }}</td>
                            <td>{{ $stock->item->name ?? '-' }}</td>
                            <td>{{ $stock->supplier->name ?? $stock->supplierUser->name ?? '-' }}</td>
                            <td>{{ $stock->quantity }}</td>
                            <td>{{ $stock->item->unit ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($stock->tanggal_masuk)->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $stock->status === 'approved' ? 'success' : 'warning text-dark' }}">
                                    {{ ucfirst($stock->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('stock-in.show', $stock->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('stock-in.edit', $stock->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('stock-in.destroy', $stock->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                                @if($stock->status === 'pending')
                                    <form action="{{ route('stock-in.approve', $stock->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui permintaan ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    {{-- PO yang belum dikirim (jika ingin ditampilkan di daftar) --}}
                    @if(isset($pendingPOs) && $pendingPOs->count() > 0)
                        @foreach($pendingPOs as $po)
                            @foreach($po->items as $poItem)
                                <tr>
                                    <td>PO-{{ $po->id }}</td>
                                    <td>{{ $poItem->item->kode_barang ?? '-' }}</td>
                                    <td>{{ $poItem->item->name ?? '-' }}</td>
                                    <td>{{ $po->supplier->name ?? '-' }}</td>
                                    <td>{{ $poItem->quantity }}</td>
                                    <td>{{ $poItem->item->unit ?? '-' }}</td>
                                    <td><em>Belum dikirim</em></td>
                                    <td><span class="badge bg-secondary">Menunggu Supplier</span></td>
                                    <td><em>-</em></td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endif

                    @if($stockIns->isEmpty() && (!isset($pendingPOs) || $pendingPOs->isEmpty()))
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data barang masuk atau PO.</td>
                        </tr>
                    @endif
                </tbody>

                {{-- Total --}}
                @if($stockIns->count() > 0)
                    <tfoot>
                        <tr class="table-secondary fw-bold">
                            <td colspan="4" class="text-end">Total</td>
                            <td>{{ $totalJumlah }}</td>
                            <td colspan="4"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
