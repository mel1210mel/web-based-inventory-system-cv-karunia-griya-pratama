@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Detail Barang</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="mb-3">
                <h5 class="card-title mb-2">Kode Barang</h5>
                <p class="card-text">{{ $item->kode_barang }}</p>
            </div>

            <div class="mb-3">
                <h5 class="card-title mb-2">Nama Barang</h5>
                <p class="card-text">{{ $item->name }}</p>
            </div>

            <div class="mb-3">
                <h5 class="card-title mb-2">Satuan</h5>
                <p class="card-text">{{ $item->unit }}</p>
            </div>

            <div class="mb-3">
                <h5 class="card-title mb-2">Berat</h5>
                <p class="card-text">{{ $item->weight }} gram</p>
            </div>

            <div class="mb-3">
                <h5 class="card-title mb-2">Harga</h5>
                <p class="card-text">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
            </div>

            <div class="mb-3">
                <h5 class="card-title mb-2">Stok</h5>
                <p class="card-text">{{ $item->stok }} {{ $item->unit }}</p>
            </div>

            <a href="{{ route('items.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
