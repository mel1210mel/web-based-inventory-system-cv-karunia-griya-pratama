<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-KGP | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/dashboard.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        #sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #0d6efd;
            color: #fff;
            width: 220px;
            overflow-y: auto;
        }

        #content {
            margin-left: 220px;
            padding: 20px;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div class="bg-primary text-white sidebar" id="sidebar">
            <h4 class="p-3">SI-KGP</h4>
            @auth
                <ul class="nav flex-column">
                    @php $role = Auth::user()->role; @endphp

                    {{-- Dashboard untuk masing-masing peran --}}
                    @if ($role === 'owner')
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link text-white">Dashboard</a>
                        </li>
                    @elseif ($role === 'supplier')
                        <li class="nav-item">
                            <a href="{{ route('supplier.dashboard') }}" class="nav-link text-white">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('supplier.returns') }}" class="nav-link text-white">Lihat Retur Barang</a>
                        </li>
                    @elseif ($role === 'customer')
                        <li class="nav-item">
                            <a href="{{ route('customer.dashboard') }}" class="nav-link text-white">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('returns.customer.create') }}" class="nav-link text-white">Retur Barang</a>
                        </li>
                    @endif

                    {{-- Menu khusus Owner --}}
                    @if ($role === 'owner')
                        <li class="nav-item">
                            <a href="{{ route('reports.index') }}" class="nav-link text-white">Laporan Barang</a>
                        </li>
                    @endif

                    {{-- Menu khusus Admin --}}
                    @if ($role === 'admin')
                        <li class="nav-item">
                            <a href="{{ route('items.index') }}" class="nav-link text-white">Data Barang</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('suppliers.index') }}" class="nav-link text-white">Data Supplier</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('stock-in.index') }}" class="nav-link text-white">Barang Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('stock-out.index') }}" class="nav-link text-white">Barang Keluar</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('returns.index') }}" class="nav-link text-white">Retur Barang</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reports.index') }}" class="nav-link text-white">Laporan Barang</a>
                        </li>
                    @endif

                    {{-- Logout --}}
                    <li class="nav-item mt-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light w-100 text-start d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-box-arrow-right me-2" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M6 3.5A.5.5 0 0 1 6.5 3h6a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2H7v9h5v-2a.5.5 0 0 1 1 0v2a.5.5 0 0 1-.5.5h-6a.5.5 0 0 1-.5-.5v-10z"/>
                                    <path fill-rule="evenodd" d="M11.354 8.354a.5.5 0 0 0 0-.708L9.172 5.464a.5.5 0 1 0-.708.708L10.293 8l-1.829 1.828a.5.5 0 0 0 .708.708l2.182-2.182z"/>
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            @endauth
        </div>

        <div class="p-4 flex-grow-1" id="content">
            @yield('content')
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Tambahan agar script tambahan di blade lainnya dijalankan --}}
    @yield('scripts')
</body>
</html>