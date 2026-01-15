@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Dashboard</h2>

    <!-- Filter Tanggal -->
    <form method="GET" action="{{ route('dashboard') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
        </div>
        <div class="col-md-4">
            <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">Filter</button>
        </div>
    </form>

    <!-- Kartu Ringkasan -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center p-3 shadow">
                <h6>Total Barang Keseluruhan</h6>
                <h3 class="text-danger">{{ $totalBarangKeseluruhan }}</h3>
                <small class="text-muted">Unit Barang (masuk + keluar)</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-3 shadow">
                <h6>Barang Masuk</h6>
                <h3 class="text-success">{{ $totalStockIn }}</h3>
                <small class="text-muted">Unit Barang</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-3 shadow">
                <h6>Barang Keluar</h6>
                <h3 class="text-primary">{{ $totalStockOut }}</h3>
                <small class="text-muted">Unit Barang</small>
            </div>
        </div>
    </div>

    <!-- Grafik -->
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card p-3 shadow">
                <h6 class="mb-3 text-center">Grafik Barang Keluar</h6>
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 shadow">
                <h6 class="mb-3 text-center">Grafik Barang Masuk</h6>
                <canvas id="emailChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart JS -->
<script>
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: @json($revenueLabels),
            datasets: [{
                label: 'Barang Keluar',
                data: @json($revenueData),
                backgroundColor: '#4e73df'
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    title: { display: true, text: 'Tanggal' }
                },
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah' }
                }
            }
        }
    });

    const emailCtx = document.getElementById('emailChart').getContext('2d');
    new Chart(emailCtx, {
        type: 'line',
        data: {
            labels: @json($emailLabels),
            datasets: [{
                label: 'Barang Masuk',
                data: @json($emailData),
                borderColor: '#1cc88a',
                backgroundColor: 'rgba(28,200,138,0.2)',
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    title: { display: true, text: 'Tanggal' }
                },
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah' }
                }
            }
        }
    });
</script>
@endsection
