@extends('layouts.app') {{-- atau layout sesuai sistemmu --}}

@section('content')
<div class="container">
    <h2 class="text-warning"><strong>Dashboard Customer</strong></h2>
    <p>Selamat datang, <strong>Customer {{ Auth::user()->name }}</strong>! Silakan pesan barang dari gudang.</p>

    <a href="{{ route('stock-out.create') }}" class="btn btn-warning mb-3">
        + Tambah Permintaan Pembelian Barang
    </a>

    <h4>Status Pemesanan</h4>
    @if($stockouts->isEmpty())
        <div class="alert alert-info">Belum ada permintaan barang keluar.</div>
    @else
    <table class="table table-bordered table-striped">
        <thead class="bg-warning text-white">
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Satuan</th> {{-- Tambahan kolom --}}
                <th>Tanggal Permintaan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockouts as $i => $out)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $out->item->kode_barang }}</td>
                    <td>{{ $out->item->name }}</td>
                    <td>{{ $out->quantity }}</td>
                    <td>{{ $out->item->unit ?? '-' }}</td> {{-- Kolom satuan --}}
                    <td>{{ \Carbon\Carbon::parse($out->tanggal_keluar)->format('d M Y') }}</td>
                    <td>
                        @if($out->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($out->status === 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($out->status) }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
