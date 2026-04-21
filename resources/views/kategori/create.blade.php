<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<h1 class="main-title">Tambah Kategori</h1>

<div class="card card-form">
    <form action="/kategori" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" placeholder="Masukkan nama kategori">
        </div>

        <div class="button-group">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="/kategori" class="btn btn-back">Batal</a>
        </div>
    </form>
</div>

</body>
</html>