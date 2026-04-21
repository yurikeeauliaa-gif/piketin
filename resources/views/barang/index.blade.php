<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <h1 class="main-title">Data Barang</h1>
<div class="wrapper">
        <div class="card">

    <div class="button-group">
    <a href="/" class="btn btn-back">← Kembali</a>
</div>

    <table>
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $b)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $b->nama_barang }}</td>
                <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
                <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                <td>{{ $b->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
</body>
</html>