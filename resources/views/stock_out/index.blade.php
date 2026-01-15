@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Barang Keluar</h2>
        @php
        $routeName = auth()->user()->role === 'customer' ? 'customer.stock-out.create' : 'stock-out.create';
    @endphp
    <a href="{{ route($routeName) }}" class="btn btn-primary mb-3">Tambah Barang Keluar</a>

    <!-- Form Filter -->
    <form method="GET" class="row mb-3">
        <div class="col-md-3">
            <label for="kode_barang" class="form-label">Kode Barang</label>
            <select name="kode_barang" id="kode_barang" class="form-control">
                <option value="">Semua Barang</option>
                @isset($items)
                    @foreach($items as $item)
                        <option value="{{ $item->kode_barang }}" {{ request('kode_barang') == $item->kode_barang ? 'selected' : '' }}>
                            {{ $item->kode_barang }} - {{ $item->name }}
                        </option>
                    @endforeach
                @endisset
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
                <option value="">Semua</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">Filter</button>
        </div>
    </form>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Penerima</th>
                        <th>Tanggal Keluar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockouts ?? [] as $stock)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ optional($stock->item)->kode_barang ?? '-' }}</td>
                            <td>{{ optional($stock->item)->name ?? '-' }}</td>
                            <td>{{ $stock->quantity }}</td>
                            <td>{{ optional($stock->item)->unit ?? '-' }}</td>
                            <td>{{ $stock->receiver_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($stock->tanggal_keluar)->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $stock->status === 'approved' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($stock->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('stock-out.show', $stock->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('stock-out.edit', $stock->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('stock-out.destroy', $stock->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>

                                @if ($stock->status == 'pending')
                                    <form action="{{ route('stock-out.approve', $stock->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui permintaan ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data barang keluar.</td>
                        </tr>
                    @endforelse
                </tbody>

                <!-- Total -->
                <tfoot>
                    <tr class="table-secondary fw-bold">
                        <td colspan="3" class="text-end">Total</td>
                        <td>{{ $totalQuantity ?? 0 }}</td>
                        <td colspan="5"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
