@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Barang Keluar</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $storeRoute = auth()->user()->role === 'customer' ? 'customer.stock-out.store' : 'stock-out.store';
    @endphp

    <form action="{{ route($storeRoute) }}" method="POST" id="multiForm">
        @csrf  {{-- ✅ Inilah baris yang memperbaiki error Page Expired --}}

        {{-- NAMA PENERIMA --}}
        <div class="mb-3">
            <label for="receiver_name" class="form-label">Nama Penerima</label>
            <input type="text" name="receiver_name" class="form-control" required>
        </div>

        {{-- TANGGAL KELUAR --}}
        <div class="mb-3">
            <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
            <input type="date" name="tanggal_keluar" class="form-control" value="{{ now()->toDateString() }}" required>
        </div>

        {{-- TABEL BARANG --}}
        <div class="table-responsive">
            <table class="table table-bordered" id="itemTable">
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
                <tbody id="itemBody">
                    <tr>
                        <td>
                            <select name="items[0][item_id]" class="form-select" onchange="updateRowInfo(this)" required>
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
                        <td><input type="text" class="form-control kode" readonly></td>
                        <td><input type="number" name="items[0][quantity]" class="form-control jumlah" min="1" oninput="validateStock(this)" required></td>
                        <td><input type="text" class="form-control unit" readonly></td>
                        <td><input type="text" class="form-control stok" readonly></td>
                        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button type="button" class="btn btn-secondary mb-3" onclick="addRow()">+ Tambah Baris</button>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
            <a href="{{ route('stock-out.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
    let rowIndex = 1;

    function addRow() {
        const tbody = document.getElementById('itemBody');
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select name="items[${rowIndex}][item_id]" class="form-select" onchange="updateRowInfo(this)" required>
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
            <td><input type="text" class="form-control kode" readonly></td>
            <td><input type="number" name="items[${rowIndex}][quantity]" class="form-control jumlah" min="1" oninput="validateStock(this)" required></td>
            <td><input type="text" class="form-control unit" readonly></td>
            <td><input type="text" class="form-control stok" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
        `;
        tbody.appendChild(newRow);
        rowIndex++;
    }

    function removeRow(button) {
        const row = button.closest('tr');
        row.remove();
    }

    function updateRowInfo(select) {
        const selected = select.options[select.selectedIndex];
        const row = select.closest('tr');
        row.querySelector('.kode').value = selected.getAttribute('data-kode') || '';
        row.querySelector('.unit').value = selected.getAttribute('data-unit') || '';
        row.querySelector('.stok').value = selected.getAttribute('data-stok') || '';
        validateStock(row.querySelector('.jumlah'));
    }

    function validateStock(input) {
        const row = input.closest('tr');
        const stok = parseInt(row.querySelector('.stok').value || 0);
        const jumlah = parseInt(input.value || 0);
        const submitBtn = document.getElementById('submitBtn');

        if (jumlah > stok) {
            input.classList.add('is-invalid');
            submitBtn.disabled = true;
        } else {
            input.classList.remove('is-invalid');
            submitBtn.disabled = false;
        }
    }
</script>
@endsection
