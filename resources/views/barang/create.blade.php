<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<h1 class="main-title">Tambah Barang</h1>

<div class="card card-form">
    <form action="{{ url('/barang') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama barang">
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" placeholder="Masukkan harga">
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" placeholder="Masukkan jumlah stok">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="button-group">
            <button type="submit" class="btn btn-success">Simpan Barang</button>
            <a href="{{ url('/') }}" class="btn btn-back">Batal</a>
        </div>

    </form>
</div>

</body>
</html>