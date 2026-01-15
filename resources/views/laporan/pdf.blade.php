<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Laporan Stok Barang</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Satuan</th>
                <th>Stok Masuk</th>
                <th>Stok Keluar</th>
                <th>Barang Retur</th>
                <th>Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stokBarang as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item['kode_barang'] }}</td>
                <td>{{ $item['nama_barang'] }}</td>
                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                <td>{{ $item['unit'] }}</td>
                <td>{{ $item['stok_masuk'] }}</td>
                <td>{{ $item['stok_keluar'] }}</td>
                <td>{{ $item['stok_retur'] }}</td>
                <td>{{ $item['stok_akhir'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
