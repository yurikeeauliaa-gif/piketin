<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<h1 class="main-title">Edit Barang</h1>

<div class="card card-form">
    <form action="/barang/{{ $barang->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" class="form-control" name="nama_barang" value="{{ $barang->nama_barang }}" required>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" class="form-control" name="harga" value="{{ $barang->harga }}" required>
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" class="form-control" name="stok" value="{{ $barang->stok }}" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control">
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ $barang->kategori_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="button-group">
            <button type="submit" class="btn btn-success">Update</button>
            <a href="/" class="btn btn-back">Batal</a>
        </div>
    </form>
</div>

</body>
</html>