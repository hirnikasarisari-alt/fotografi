<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peralatan Fotografi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 { color: #333; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #334155;
            color: white;
        }

        .btn {
            padding: 8px 12px;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .add { background: #2563eb; }
        .edit { background: #e99b20; }
        .delete { background: #dc3545; }

        .success {
            background: #d1fae5;
            padding: 12px;
            margin: 15px 0;
        }
    </style>
</head>

<body>
<div class="container">

    <h2>Data Peralatan Fotografi</h2>
    <p>Sistem Informasi Penyewaan Peralatan Fotografi</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('peralatan.create') }}" class="btn add">
        + Tambah Peralatan
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Harga Sewa</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($peralatan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_alat }}</td>
                    <td>{{ $item->nama_alat }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>{{ $item->kondisi }}</td>
                    <td>
                        <a href="{{ route('peralatan.edit', $item->id) }}"
                           class="btn edit">Edit</a>

                        <form action="{{ route('peralatan.destroy', $item->id) }}"
                              method="POST" style="display:inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn delete"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center">
                        Belum ada data peralatan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
</body>
</html>