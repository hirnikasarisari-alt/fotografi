
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peralatan Fotografi</title>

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

        .form-group.full {
            grid-column: span 2;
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
            background: #fff;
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

        .btn-save {
            background: #9b6688;
            color: white;
        }

        .btn-save:hover {
            background: #80516f;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: span 1;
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
        <h2>Tambah Peralatan Fotografi</h2>
        <p>Silakan lengkapi informasi peralatan fotografi di bawah ini.</p>
    </div>

    <div class="form-card">
        <form action="{{ route('peralatan.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Kode Alat</label>
                    <input type="text" name="kode_alat"
                        value="{{ old('kode_alat') }}"
                        placeholder="Contoh: CAM001">
                    @error('kode_alat') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Nama Alat</label>
                    <input type="text" name="nama_alat"
                        value="{{ old('nama_alat') }}"
                        placeholder="Masukkan nama alat">
                    @error('nama_alat') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="">Pilih kategori</option>
                        <option value="Kamera" {{ old('kategori') == 'Kamera' ? 'selected' : '' }}>Kamera</option>
                        <option value="Lensa" {{ old('kategori') == 'Lensa' ? 'selected' : '' }}>Lensa</option>
                        <option value="Lighting" {{ old('kategori') == 'Lighting' ? 'selected' : '' }}>Lighting</option>
                        <option value="Aksesoris" {{ old('kategori') == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                    </select>
                    @error('kategori') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Harga Sewa (Rp)</label>
                    <input type="number" name="harga_sewa"
                        value="{{ old('harga_sewa') }}"
                        placeholder="Contoh: 150000">
                    @error('harga_sewa') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok"
                        value="{{ old('stok') }}"
                        placeholder="Masukkan jumlah stok">
                    @error('stok') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Kondisi</label>
                    <select name="kondisi">
                        <option value="">Pilih kondisi</option>
                        <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak Ringan" {{ old('kondisi') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat" {{ old('kondisi') == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                    @error('kondisi') <div class="error">{{ $message }}</div> @enderror
                </div>

            </div>

            <div class="buttons">
                <a href="{{ route('peralatan.index') }}" class="btn btn-back">Kembali</a>
                <button type="submit" class="btn btn-save">Simpan Data</button>
            </div>
        </form>
    </div>

</div>
</body>
</html>
