@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Retur Barang ke Admin</h2>
    <div class="card shadow-sm p-4">
        <form method="POST" action="{{ route('returns.customer.store') }}">
            @csrf

            {{-- ITEM BARANG --}}
            <div class="mb-3">
                <label for="item_id" class="form-label fw-bold">Item Barang</label>
                <select name="item_id" id="item_id" class="form-select @error('item_id') is-invalid @enderror" onchange="updateItemInfo()" required>
                    <option value="">-- Pilih Jenis Barang --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}"
                            data-kode="{{ $item->kode_barang }}"
                            data-unit="{{ $item->unit }}">
                            {{ $item->kode_barang }} - {{ $item->name }}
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

            {{-- QUANTITY --}}
            <div class="mb-3">
                <label for="quantity" class="form-label fw-bold">Jumlah Retur</label>
                <div class="input-group">
                    <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" required min="1">
                    <span class="input-group-text" id="unit-label">unit</span>
                </div>
                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- ALASAN RETUR --}}
            <div class="mb-3">
                <label for="reason" class="form-label fw-bold">Alasan Retur</label>
                <select name="reason" class="form-select @error('reason') is-invalid @enderror" required>
                    <option value="">-- Pilih Alasan Retur --</option>
                    <option value="Barang Rusak">Barang Rusak</option>
                    <option value="Barang Tidak Sesuai">Barang Tidak Sesuai</option>
                    <option value="Jumlah Barang Tidak Sesuai">Jumlah Barang Tidak Sesuai</option>
                </select>
                @error('reason')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- TANGGAL RETUR --}}
            <div class="mb-3">
                <label for="return_date" class="form-label fw-bold">Tanggal Retur</label>
                <input type="date" name="return_date" class="form-control @error('return_date') is-invalid @enderror" required value="{{ now()->toDateString() }}">
                @error('return_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Kirim Retur</button>
            </div>
        </form>
    </div>
</div>

{{-- SCRIPT --}}
<script>
    function updateItemInfo() {
        const select = document.getElementById('item_id');
        const selected = select.options[select.selectedIndex];
        
        const kode = selected.getAttribute('data-kode') || '';
        const unit = selected.getAttribute('data-unit') || 'unit';

        document.getElementById('kode_barang').value = kode;
        document.getElementById('unit-label').innerText = unit;
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateItemInfo(); // update info saat pertama kali halaman dimuat
    });
</script>
@endsection
