@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Detail Barang Keluar</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Kode Barang:</strong> {{ $stockOut->item->kode_barang ?? '-' }}</p>
            <p><strong>Nama Barang:</strong> {{ $stockOut->item->name ?? '-' }}</p>
            <p><strong>Jumlah Keluar:</strong> {{ $stockOut->quantity }} {{ $stockOut->item->unit ?? 'unit' }}</p>
            <p><strong>Penerima:</strong> {{ $stockOut->receiver_name }}</p>
            <p><strong>Tanggal Keluar:</strong> {{ \Carbon\Carbon::parse($stockOut->tanggal_keluar)->translatedFormat('d F Y') }}</p>

            <a href="{{ route('stock-out.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
