@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Tambah Retur Barang</h2>
    <div class="card shadow-sm p-4">
        <form method="POST" action="{{ route('returns.store') }}">
            @csrf

            {{-- RETUR DARI --}}
            <div class="mb-3">
                <label for="retur_from" class="form-label fw-bold">Retur Dari</label>
                <select name="retur_from" id="retur_from" class="form-select @error('retur_from') is-invalid @enderror" required>
                    <option value="">-- Pilih --</option>
                    <option value="supplier" {{ old('retur_from') == 'supplier' ? 'selected' : '' }}>Supplier</option>
                    <option value="customer" {{ old('retur_from') == 'customer' ? 'selected' : '' }}>Customer</option>
                </select>
                @error('retur_from')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- ITEM BARANG --}}
            <div class="mb-3">
                <label for="item_id" class="form-label fw-bold">Item Barang</label>
                <select name="item_id" id="item_id" class="form-select @error('item_id') is-invalid @enderror" onchange="updateItemInfo()" required>
                    <option value="">Pilih Jenis Barang</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}"
                            data-kode="{{ $item->kode_barang }}"
                            data-unit="{{ $item->unit }}"
                            {{ old('item_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- KODE BARANG --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Kode Barang</label>
                <input type="text" id="kode_barang" class="form-control" readonly>
            </div>

            {{-- JUMLAH --}}
            <div class="mb-3">
                <label for="quantity" class="form-label fw-bold">Jumlah</label>
                <div class="input-group">
                    <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                        value="{{ old('quantity') }}" required min="1">
                    <span class="input-group-text" id="unit-label">unit</span>
                </div>
                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- ALASAN --}}
            <div class="mb-3">
                <label for="reason" class="form-label fw-bold">Alasan Retur</label>
                <select name="reason" class="form-select @error('reason') is-invalid @enderror" required>
                    <option value="">-- Pilih Alasan Retur --</option>
                    <option value="Barang Rusak" {{ old('reason') == 'Barang Rusak' ? 'selected' : '' }}>Barang Rusak</option>
                    <option value="Barang Tidak Sesuai" {{ old('reason') == 'Barang Tidak Sesuai' ? 'selected' : '' }}>Barang Tidak Sesuai</option>
                    <option value="Jumlah Barang Tidak Sesuai" {{ old('reason') == 'Jumlah Barang Tidak Sesuai' ? 'selected' : '' }}>Jumlah Barang Tidak Sesuai</option>
                </select>
                @error('reason')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- TANGGAL --}}
            <div class="mb-3">
                <label for="return_date" class="form-label fw-bold">Tanggal Retur</label>
                <input type="date" name="return_date" class="form-control @error('return_date') is-invalid @enderror"
                    value="{{ old('return_date', now()->toDateString()) }}" required>
                @error('return_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('returns.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Retur Barang</button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateItemInfo() {
        const selected = document.getElementById('item_id').selectedOptions[0];
        document.getElementById('kode_barang').value = selected?.getAttribute('data-kode') || '';
        document.getElementById('unit-label').innerText = selected?.getAttribute('data-unit') || 'unit';
    }
    window.onload = updateItemInfo;
</script>
@endsection
