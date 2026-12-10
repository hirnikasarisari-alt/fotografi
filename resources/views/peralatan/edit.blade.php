
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peralatan Fotografi</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f7f5f8;
            color: #333;
            padding: 40px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h2 {
            color: #754d68;
            margin-bottom: 8px;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e2dce2;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus {
            border-color: #b77b9f;
            box-shadow: 0 0 0 3px rgba(183,123,159,0.12);
        }

        .error {
            color: #d9534f;
            font-size: 12px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-back {
            background: #eee9ed;
            color: #555;
        }

        .btn-update {
            background: #9b6688;
            color: white;
        }

        .btn-update:hover {
            background: #80516f;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h2>Edit Peralatan Fotografi</h2>
        <p>Perbarui informasi peralatan sesuai data terbaru.</p>
    </div>

    <div class="form-card">
        <form action="{{ route('peralatan.update', $peralatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>Kode Alat</label>
                    <input type="text" name="kode_alat"
                        value="{{ old('kode_alat', $peralatan->kode_alat) }}">
                    @error('kode_alat') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Nama Alat</label>
                    <input type="text" name="nama_alat"
                        value="{{ old('nama_alat', $peralatan->nama_alat) }}">
                    @error('nama_alat') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="">Pilih kategori</option>
                        @foreach (['Kamera', 'Lensa', 'Lighting', 'Aksesoris'] as $kategori)
                            <option value="{{ $kategori }}"
                                {{ old('kategori', $peralatan->kategori) == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Harga Sewa (Rp)</label>
                    <input type="number" name="harga_sewa"
                        value="{{ old('harga_sewa', $peralatan->harga_sewa) }}">
                    @error('harga_sewa') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok"
                        value="{{ old('stok', $peralatan->stok) }}">
                    @error('stok') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Kondisi</label>
                    <select name="kondisi">
                        <option value="">Pilih kondisi</option>
                        @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisi)
                            <option value="{{ $kondisi }}"
                                {{ old('kondisi', $peralatan->kondisi) == $kondisi ? 'selected' : '' }}>
                                {{ $kondisi }}
                            </option>
                        @endforeach
                    </select>
                    @error('kondisi') <div class="error">{{ $message }}</div> @enderror
                </div>

            </div>

            <div class="buttons">
                <a href="{{ route('peralatan.index') }}" class="btn btn-back">Kembali</a>
                <button type="submit" class="btn btn-update">Update Data</button>
            </div>
        </form>
    </div>

</div>
</body>
</html>
