@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-primary fw-bold mb-3">Dashboard Supplier</h2>
    <p class="mb-4">
        Halo, <strong>{{ Auth::user()->name }}</strong>! Silakan tanggapi permintaan barang dari Admin (PO).
    </p>

    <div class="d-flex gap-3 mb-3">
        {{-- Hanya tampilkan tombol untuk melihat PO --}}
        <a href="{{ route('supplier.po.index') }}" class="btn btn-outline-primary shadow rounded-pill px-4">
            📄 Lihat Purchase Order dari Admin
        </a>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <div class="mt-5">
        <h5 class="fw-semibold">Status Pengiriman</h5>
        <p>Anda dapat memantau status permintaan barang yang sudah dikirim atau menunggu persetujuan admin.</p>

        @if($stockIns->isEmpty())
            <div class="alert alert-info">Belum ada permintaan pengiriman barang.</div>
        @else
            <table class="table table-bordered mt-3 table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Tanggal Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockIns as $stock)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $stock->item->kode_barang ?? '-' }}</td>
                            <td>{{ $stock->item->name ?? '-' }}</td>
                            <td>{{ $stock->quantity }}</td>
                            <td>{{ $stock->item->unit ?? '-' }}</td>
                            <td>
                                {{ $stock->tanggal_masuk ? \Carbon\Carbon::parse($stock->tanggal_masuk)->format('d M Y') : '-' }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $stock->status === 'approved' ? 'success' : 'warning text-dark' }}">
                                    {{ ucfirst($stock->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
