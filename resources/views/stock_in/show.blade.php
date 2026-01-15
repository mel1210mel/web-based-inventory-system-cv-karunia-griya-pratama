@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Detail Barang Masuk</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Kode Barang:</strong> {{ $stockIn->item->kode_barang }}</p>
            <p><strong>Nama Barang:</strong> {{ $stockIn->item->name }}</p>
            <p><strong>Jumlah:</strong> {{ $stockIn->quantity }} {{ $stockIn->item->unit ?? 'unit' }}</p>
            <p><strong>Tanggal Masuk:</strong> {{ \Carbon\Carbon::parse($stockIn->date)->translatedFormat('d F Y') }}</p>

            <a href="{{ route('stock-in.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
