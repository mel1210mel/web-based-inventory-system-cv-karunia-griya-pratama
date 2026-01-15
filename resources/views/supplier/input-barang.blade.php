@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Permintaan Barang Masuk</h2>

    {{-- Tampilkan nama supplier --}}
    <div class="mb-3">
        <label class="form-label">Supplier</label>
        <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
        <input type="hidden" name="supplier_user_id" value="{{ Auth::id() }}">
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock-in.storeMultiple') }}" method="POST">
        @csrf

        {{-- Tanggal Masuk --}}
        <div class="mb-3">
            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', now()->toDateString()) }}" required>
        </div>

        {{-- Dynamic Table Input --}}
        <table class="table table-bordered align-middle" id="barang-table">
            <thead class="table-light">
                <tr>
                    <th>Barang</th>
                    <th>Kode</th>
                    <th>Jumlah</th>
                    <th>Unit</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="barang-body">
                <tr>
                    <td>
                        <select name="items[0][item_id]" class="form-select item-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}"
                                    data-kode="{{ $item->kode_barang }}"
                                    data-unit="{{ $item->unit }}"
                                    data-stok="{{ $item->stok }}">
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" class="form-control kode-barang" readonly></td>
                    <td><input type="number" name="items[0][quantity]" class="form-control" min="1" required></td>
                    <td><input type="text" class="form-control unit-barang" readonly></td>
                    <td><input type="text" class="form-control stok-barang" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm btn-remove">Hapus</button></td>
                </tr>
            </tbody>
        </table>

        <button type="button" class="btn btn-secondary mb-3" id="btn-add-row">+ Tambah Baris</button>

        <div class="d-flex justify-content-between">
            <a href="{{ route('supplier.dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>

<script>
    let rowCount = 1;

    document.getElementById('btn-add-row').addEventListener('click', function () {
        const tableBody = document.getElementById('barang-body');
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select name="items[${rowCount}][item_id]" class="form-select item-select" required>
                    <option value="">-- Pilih --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}"
                            data-kode="{{ $item->kode_barang }}"
                            data-unit="{{ $item->unit }}"
                            data-stok="{{ $item->stok }}">
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" class="form-control kode-barang" readonly></td>
            <td><input type="number" name="items[${rowCount}][quantity]" class="form-control" min="1" required></td>
            <td><input type="text" class="form-control unit-barang" readonly></td>
            <td><input type="text" class="form-control stok-barang" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm btn-remove">Hapus</button></td>
        `;
        tableBody.appendChild(newRow);
        rowCount++;
    });

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('item-select')) {
            const selected = e.target.options[e.target.selectedIndex];
            const row = e.target.closest('tr');
            row.querySelector('.kode-barang').value = selected.getAttribute('data-kode') || '';
            row.querySelector('.unit-barang').value = selected.getAttribute('data-unit') || '';
            row.querySelector('.stok-barang').value = selected.getAttribute('data-stok') || '';
        }
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-remove')) {
            e.target.closest('tr').remove();
        }
    });
</script>
@endsection
