@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Retur dari Admin</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kode Barang</th>
                        <th>Jumlah</th>
                        <th>Alasan</th>
                        <th>Tanggal Retur</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $index => $return)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $return->item->name }}</td>
                            <td>{{ $return->item->kode_barang }}</td>
                            <td>{{ $return->quantity }} {{ $return->item->unit }}</td>
                            <td>{{ $return->reason }}</td>
                            <td>{{ \Carbon\Carbon::parse($return->return_date)->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data retur.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
