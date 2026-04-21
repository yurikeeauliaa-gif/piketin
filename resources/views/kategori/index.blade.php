<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <h1 class="main-title">DATA KATEGORI</h1>

    <div class="wrapper">
        <div class="card">
            
            <div class="button-group">
    <a href="/" class="btn btn-back">← Kembali</a>
    <a href="/kategori/create" class="btn btn-success">+ Tambah Kategori</a>
</div>

            <table>
                <thead>
                    <tr>
                        <th width="70">No</th>
                        <th>Nama Kategori</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $k)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>
                            <div class="action-group">
                                <a href="{{ url('/kategori/'.$k->id.'/edit') }}" class="link-edit">Edit</a>
                                <form action="{{ url('/kategori/'.$k->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 20px;">Belum ada data.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</body>
</html>