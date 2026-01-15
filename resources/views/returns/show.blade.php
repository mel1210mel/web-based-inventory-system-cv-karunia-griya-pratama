@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Detail Retur Barang</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Kode Barang:</strong> {{ $productReturn->item->kode_barang ?? '-' }}</p>
            <p><strong>Nama Barang:</strong> {{ $productReturn->item->name ?? '-' }}</p>
            <p><strong>Jumlah:</strong> {{ $productReturn->quantity }} {{ $productReturn->item->unit ?? 'unit' }}</p>
            <p><strong>Alasan:</strong> {{ $productReturn->reason }}</p>
            <p><strong>Tanggal Retur:</strong> {{ \Carbon\Carbon::parse($productReturn->return_date)->translatedFormat('d F Y') }}</p>

            <a href="{{ route('returns.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
