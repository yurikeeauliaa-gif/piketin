<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<div class="wrapper">
    <div class="card card-kategori">
        <h1 class="main-title">Edit Kategori</h1>
        <form action="/kategori/{{ $kategori->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" class="form-control" name="nama_kategori" value="{{ $kategori->nama_kategori }}" required autofocus>
            </div>
            <div class="button-group">
    <button type="submit" class="btn btn-success">Update</button>
    <a href="/kategori" class="btn btn-back">Batal</a>
</div>
        </form>
    </div>
</div>
</body>
</html>