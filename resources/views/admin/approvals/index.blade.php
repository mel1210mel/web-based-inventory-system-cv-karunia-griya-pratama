@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Persetujuan Permintaan Barang</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <h5>Permintaan Barang Masuk (Pemasok)</h5>
    <table class="table table-bordered mb-5">
        <thead class="table-light">
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Supplier</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendingIns as $in)
                <tr>
                    <td>{{ $in->item->name }}</td>
                    <td>{{ $in->quantity }}</td>
                    <td>{{ $in->supplierUser->name ?? '-' }}</td>
                    <td>{{ $in->tanggal_masuk }}</td>
                    <td>
                        <form action="{{ route('admin.approvals.approve-in', $in->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-success btn-sm" onclick="return confirm('Setujui permintaan ini?')">Setujui</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada permintaan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h5>Permintaan Barang Keluar (Pelanggan)</h5>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Penerima</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendingOuts as $out)
                <tr>
                    <td>{{ $out->item->name }}</td>
                    <td>{{ $out->quantity }}</td>
                    <td>{{ $out->receiver_name }}</td>
                    <td>{{ $out->tanggal_keluar }}</td>
                    <td>
                        <form action="{{ route('admin.approvals.approve-out', $out->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-success btn-sm" onclick="return confirm('Setujui permintaan ini?')">Setujui</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada permintaan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
