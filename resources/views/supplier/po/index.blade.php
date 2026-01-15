@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Purchase Order dari Admin</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($purchaseOrders->isEmpty())
        <div class="alert alert-info">Belum ada PO dari admin.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach ($purchaseOrders as $po)
                    @foreach ($po->items as $item)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $item->item->name ?? '-' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->item->unit ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $po->status === 'approved' ? 'success' : 'warning text-dark' }}">
                                    {{ ucfirst($po->status) }}
                                </span>
                            </td>
                            <td>
                                @if ($po->status === 'pending')
                                    <!-- Tombol Tanggapi -->
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#respondModal{{ $po->id }}">
                                        <i class="bi bi-reply-fill"></i> Tanggapi
                                    </button>

                                    <!-- Modal Konfirmasi -->
                                    <div class="modal fade" id="respondModal{{ $po->id }}" tabindex="-1" aria-labelledby="respondModalLabel{{ $po->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('supplier.po.store', $po->id) }}">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="respondModalLabel{{ $po->id }}">Konfirmasi Tanggapan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin menanggapi dan mengirim barang sesuai PO ini?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-success">Ya, Tanggapi</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">Sudah Ditanggapi</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
