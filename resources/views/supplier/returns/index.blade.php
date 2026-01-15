@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 fw-bold">Retur Barang dari Admin</h3>

    @if($returns->isEmpty())
        <div class="alert alert-info">
            Belum ada retur barang yang ditujukan kepada Anda.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped table-hover">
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
                        @foreach($returns as $index => $retur)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $retur->item->name ?? 'Barang tidak ditemukan' }}</td>
                                <td>{{ $retur->item->kode_barang ?? '-' }}</td>
                                <td>{{ $retur->quantity }} {{ $retur->item->unit ?? '' }}</td>
                                <td>{{ $retur->reason }}</td>
                                <td>{{ \Carbon\Carbon::parse($retur->return_date)->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
