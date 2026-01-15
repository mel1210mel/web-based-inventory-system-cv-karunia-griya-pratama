@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Retur Barang ke Admin</h2>
    <div class="card shadow-sm p-4">
        <form method="POST" action="{{ route('returns.customer.store') }}">
            @csrf

            <div class="mb-3">
                <label for="item_id" class="form-label fw-bold">Item Barang</label>
                <select name="item_id" id="item_id" class="form-select" onchange="updateItemInfo()" required>
                    <option value="">Pilih Barang</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}"
                            data-kode="{{ $item->kode_barang }}"
                            data-unit="{{ $item->unit }}">
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Kode Barang</label>
                <input type="text" id="kode_barang" class="form-control" readonly>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label fw-bold">Jumlah Retur</label>
                <div class="input-group">
                    <input type="number" name="quantity" class="form-control" required min="1">
                    <span class="input-group-text" id="unit-label">unit</span>
                </div>
            </div>

            <div class="mb-3">
                <label for="reason" class="form-label fw-bold">Alasan Retur</label>
                <select name="reason" class="form-select" required>
                    <option value="">-- Pilih Alasan --</option>
                    <option value="Barang Rusak">Barang Rusak</option>
                    <option value="Barang Tidak Sesuai">Barang Tidak Sesuai</option>
                    <option value="Jumlah Barang Tidak Sesuai">Jumlah Barang Tidak Sesuai</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="return_date" class="form-label fw-bold">Tanggal Retur</label>
                <input type="date" name="return_date" class="form-control" required value="{{ now()->toDateString() }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Kirim Retur</button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateItemInfo() {
        const selected = document.getElementById('item_id').selectedOptions[0];
        document.getElementById('kode_barang').value = selected.getAttribute('data-kode') || '';
        document.getElementById('unit-label').innerText = selected.getAttribute('data-unit') || 'unit';
    }
    window.onload = updateItemInfo;
</script>
@endsection
