@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Form Permintaan Barang Masuk</h2>

    <form method="POST" action="{{ route('supplier.stockin.store') }}">
        @csrf

        {{-- Nama Supplier --}}
        <div class="mb-3">
            <label class="form-label">Nama Supplier</label>
            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
        </div>

        {{-- Nama Barang --}}
        <div class="mb-3">
            <label for="item_id" class="form-label">Nama Barang</label>
            <select name="item_id" id="item_id" class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" data-unit="{{ $item->unit }}">
                        {{ $item->kode_barang }} - {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Jumlah + Satuan --}}
        <div class="mb-3">
            <label for="quantity" class="form-label">Jumlah</label>
            <div class="input-group">
                <input type="number" name="quantity" id="quantity" class="form-control" min="1" required>
                <span class="input-group-text" id="unit-label">-</span>
            </div>
        </div>

        {{-- Tanggal Masuk --}}
        <div class="mb-3">
            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Permintaan</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const itemSelect = document.getElementById('item_id');
        const unitLabel = document.getElementById('unit-label');

        itemSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const unit = selectedOption.getAttribute('data-unit');
            unitLabel.textContent = unit ? unit : '-';
        });
    });
</script>
@endsection
