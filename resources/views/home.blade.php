<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Data Barang</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <br><br>
    <h1 class="main-title">Manajemen Data Barang</h1>
<div class="wrapper">
    <br><br>
    <div class="card">
    

    <div class="nav-menu">
    <a href="/barang" class="btn btn-secondary">Barang</a>
    <a href="/kategori" class="btn btn-secondary">Kategori</a>
    <a href="/barang/create" class="btn btn-success">+ Tambah Barang</a>
</div>
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th style="text-align: center;" width="250">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                    <td style="text-align: center;">
                        <a href="/barang/{{ $b->id }}" class="btn-aksi btn-detail">Detail</a>
                        <a href="/barang/{{ $b->id }}/edit" class="btn-aksi btn-edit">Edit</a>
                        <form action="/barang/{{ $b->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-aksi btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>