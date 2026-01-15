@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Buat Purchase Order</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            {{-- GANTI ROUTE KE purchase-orders.store --}}
            <form action="{{ route('purchase-orders.store') }}" method="POST">
                @csrf

                {{-- PILIH SUPPLIER --}}
                <div class="mb-3">
                    <label for="supplier_user_id" class="form-label">Supplier</label>
                    <select name="supplier_user_id" class="form-select" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- REPEATABLE BARANG --}}
                <div id="barang-list">
                    <div class="barang-item border rounded p-3 mb-3">
                        <div class="row">
                            {{-- PILIH BARANG --}}
                            <div class="col-md-5 mb-2">
                                <label class="form-label">Barang</label>
                                <select name="items[0][item_id]" class="form-select" onchange="updateItemInfo(this)" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}"
                                            data-kode="{{ $item->kode_barang }}"
                                            data-unit="{{ $item->unit }}">
                                            {{ $item->name }} (Stok: {{ $item->stok }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- KODE BARANG --}}
                            <div class="col-md-3 mb-2">
                                <label class="form-label">Kode Barang</label>
                                <input type="text" class="form-control kode-barang" readonly>
                            </div>

                            {{-- JUMLAH & UNIT --}}
                            <div class="col-md-3 mb-2">
                                <label class="form-label">Jumlah</label>
                                <div class="input-group">
                                    <input type="number" name="items[0][quantity]" class="form-control" min="1" required>
                                    <span class="input-group-text unit-label">unit</span>
                                </div>
                            </div>

                            {{-- TOMBOL HAPUS --}}
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-sm remove-item">-</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL TAMBAH BARANG --}}
                <div class="mb-3">
                    <button type="button" class="btn btn-sm btn-success" id="addItem">+ Tambah Barang</button>
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('stock-in.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Kirim PO ke Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
    let index = 1;

    document.getElementById('addItem').addEventListener('click', () => {
        const container = document.getElementById('barang-list');
        const clone = container.children[0].cloneNode(true);

        clone.querySelectorAll('select, input').forEach((el) => {
            if (el.name.includes('item_id')) {
                el.name = `items[${index}][item_id]`;
                el.value = '';
            } else if (el.name.includes('quantity')) {
                el.name = `items[${index}][quantity]`;
                el.value = '';
            } else {
                el.value = '';
            }
        });

        clone.querySelector('.kode-barang').value = '';
        clone.querySelector('.unit-label').innerText = 'unit';

        container.appendChild(clone);
        index++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            const container = document.getElementById('barang-list');
            if (container.children.length > 1) {
                e.target.closest('.barang-item').remove();
            }
        }
    });

    function updateItemInfo(select) {
        const selected = select.options[select.selectedIndex];
        const kode = selected.getAttribute('data-kode');
        const unit = selected.getAttribute('data-unit');
        const parent = select.closest('.barang-item');

        parent.querySelector('.kode-barang').value = kode || '';
        parent.querySelector('.unit-label').innerText = unit || 'unit';
    }
</script>
@endsection
