<!DOCTYPE html>
<html>
<head>
    <title>Detail Barang</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<h1 class="main-title">Detail Barang</h1>

<div class="card card-form">

    <div class="form-group">
        <label>Nama Barang</label>
        <div class="detail-box">
            {{ $barang->nama_barang }}
        </div>
    </div>

    <div class="form-group">
        <label>Harga</label>
        <div class="detail-box">
            Rp {{ number_format($barang->harga, 0, ',', '.') }}
        </div>
    </div>

    <div class="form-group">
        <label>Stok</label>
        <div class="detail-box">
            {{ $barang->stok }}
        </div>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <div class="detail-box">
            {{ $barang->kategori->nama_kategori }}
        </div>
    </div>

    <div class="button-group">
        <a href="/" class="btn btn-back">← Kembali</a>
    </div>

</div>

</body>
</html>