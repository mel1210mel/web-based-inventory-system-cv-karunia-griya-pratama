@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Edit Barang Masuk</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('stock-in.update', $stockIn->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- NAMA BARANG --}}
                <div class="mb-3">
                    <label for="item_id" class="form-label">Nama Barang</label>
                    <select name="item_id" id="item_id" class="form-select" onchange="updateItemInfo()" required>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}"
                                data-kode="{{ $item->kode_barang }}"
                                data-unit="{{ $item->unit }}"
                                {{ $stockIn->item_id == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- KODE BARANG --}}
                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <input type="text" id="kode_barang" class="form-control" readonly>
                </div>

                {{-- SUPPLIER --}}
                <div class="mb-3">
                    <label for="supplier_id" class="form-label">Supplier</label>
                    <select name="supplier_id" id="supplier_id" class="form-select" required>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ $stockIn->supplier_id == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- JUMLAH --}}
                <div class="mb-3">
                    <label for="quantity" class="form-label">Jumlah</label>
                    <div class="input-group">
                        <input type="number"
                               name="quantity"
                               id="quantity"
                               class="form-control"
                               min="1"
                               value="{{ $stockIn->quantity }}"
                               required>
                        <span class="input-group-text" id="unit-label">unit</span>
                    </div>
                </div>

                {{-- TANGGAL MASUK --}}
                <div class="mb-3">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                    <input type="date"
                           name="tanggal_masuk"
                           id="tanggal_masuk"
                           class="form-control"
                           value="{{ $stockIn->tanggal_masuk }}"
                           required>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('stock-in.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function updateItemInfo() {
        const select = document.getElementById('item_id');
        const selected = select.options[select.selectedIndex];
        document.getElementById('kode_barang').value = selected.getAttribute('data-kode') || '';
        document.getElementById('unit-label').innerText = selected.getAttribute('data-unit') || 'unit';
    }

    window.onload = updateItemInfo;
</script>
@endsection
