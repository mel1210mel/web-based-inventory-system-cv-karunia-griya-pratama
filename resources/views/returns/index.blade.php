@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Daftar Retur Barang</h2>
    <a href="{{ route('returns.create') }}" class="btn btn-primary mb-3">Tambah Retur Barang</a>

    <!-- Form Filter -->
    <form method="GET" class="row mb-3">
        <div class="col-md-3">
            <label for="kode_barang" class="form-label">Kode Barang</label>
            <select name="kode_barang" id="kode_barang" class="form-select">
                <option value="">Semua Barang</option>
                @foreach($items as $item)
                    <option value="{{ $item->kode_barang }}" {{ request('kode_barang') == $item->kode_barang ? 'selected' : '' }}>
                        {{ $item->kode_barang }} - {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
        </div>
        <div class="col-md-3">
            <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">Filter</button>
        </div>
    </form>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Alasan</th>
                        <th>Retur Dari</th>
                        <th>Tanggal Retur</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $return)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $return->item->kode_barang ?? '-' }}</td>
                            <td>{{ $return->item->name ?? '-' }}</td>
                            <td>{{ $return->quantity }}</td>
                            <td>{{ $return->item->unit ?? '-' }}</td>
                            <td>{{ $return->reason }}</td>
                            <td>
                                @if($return->customer)
                                    Customer: {{ $return->customer->name ?? 'Tidak ditemukan' }}
                                @elseif($return->supplierUser)
                                    Supplier: {{ $return->supplierUser->name ?? 'Tidak ditemukan' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($return->return_date)->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('returns.show', $return->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('returns.edit', $return->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('returns.destroy', $return->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data retur barang.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-secondary fw-bold">
                        <td colspan="3" class="text-end">Total</td>
                        <td>{{ $totalQuantity }}</td>
                        <td colspan="5"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
