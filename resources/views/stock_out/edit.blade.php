@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Barang Keluar</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock-out.update', $stockOut->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- PILIH BARANG --}}
        <div class="mb-3">
            <label for="item_id" class="form-label">Barang</label>
            <select name="item_id" id="item_id" class="form-select" onchange="updateItemInfo()" required>
                @foreach($items as $item)
                    <option value="{{ $item->id }}"
                        data-kode="{{ $item->kode_barang }}"
                        data-unit="{{ $item->unit }}"
                        data-stok="{{ $item->stok }}"
                        {{ $item->id == $stockOut->item_id ? 'selected' : '' }}>
                        {{ $item->name }} (Stok: {{ $item->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- KODE BARANG --}}
        <div class="mb-3">
            <label class="form-label">Kode Barang</label>
            <input type="text" id="kode_barang" class="form-control" readonly>
        </div>

        {{-- NAMA PENERIMA --}}
        <div class="mb-3">
            <label for="receiver_name" class="form-label">Nama Penerima</label>
            <input type="text" name="receiver_name" class="form-control" value="{{ old('receiver_name', $stockOut->receiver_name) }}" required>
        </div>

        {{-- JUMLAH & UNIT --}}
        <div class="mb-3">
            <label for="quantity" class="form-label">Jumlah</label>
            <div class="input-group">
                <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', $stockOut->quantity) }}" min="1" required>
                <span class="input-group-text" id="unit-label">unit</span>
            </div>
        </div>

        {{-- TANGGAL KELUAR --}}
        <div class="mb-3">
            <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
            <input type="date" name="tanggal_keluar" class="form-control" value="{{ old('tanggal_keluar', \Carbon\Carbon::parse($stockOut->tanggal_keluar)->toDateString()) }}" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('stock-out.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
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
