@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Purchase Order</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($purchaseOrders->isEmpty())
        <div class="alert alert-info">Belum ada data Purchase Order.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Jumlah Item</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchaseOrders as $po)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $po->supplier->name ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $po->status === 'approved' ? 'success' : 'warning text-dark' }}">
                                {{ ucfirst($po->status) }}
                            </span>
                        </td>
                        <td>{{ $po->items->count() }} item</td>
                        <td>
                            <a href="#" class="btn btn-info btn-sm disabled">Detail</a>
                            {{-- Bisa tambahkan tombol konfirmasi di sini jika diperlukan --}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
