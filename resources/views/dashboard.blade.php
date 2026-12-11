
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Penyewaan Fotografi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #263746;
            color: white;
            padding: 25px 20px;
        }

        .sidebar h2 {
            font-size: 21px;
            margin-bottom: 35px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 10px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #40596e;
        }

        .logout {
            margin-top: 30px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            background: #dc5555;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .main {
            flex: 1;
            padding: 30px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #263746;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .welcome h2 {
            color: #263746;
            margin-bottom: 10px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 5px solid #4d819d;
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .card h2 {
            color: #263746;
            font-size: 30px;
        }

        .menu {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .menu h3 {
            color: #263746;
            margin-bottom: 20px;
        }

        .menu a {
            display: inline-block;
            padding: 12px 20px;
            margin-right: 10px;
            margin-bottom: 10px;
            background: #4d819d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .menu a:hover {
            background: #365f78;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>📷 Fotografi</h2>

        <a href="{{ route('dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="{{ route('peralatan.index') }}">
            Data Peralatan
        </a>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="main">

        <div class="header">
            <h1>Dashboard</h1>
            <p>Selamat datang di Sistem Penyewaan Peralatan Fotografi.</p>
        </div>

        <div class="welcome">
            <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
            <p>Selamat datang di halaman dashboard admin. Kelola data peralatan fotografi dengan mudah melalui sistem ini.</p>
        </div>

        <div class="stats">

            <div class="card">
                <h3>Total Peralatan</h3>
                <h2>{{ $totalPeralatan }}</h2>
            </div>

            <div class="card">
                <h3>Total Stok</h3>
                <h2>{{ $totalStok }}</h2>
            </div>

            <div class="card">
                <h3>Total Kategori</h3>
                <h2>{{ $totalKategori }}</h2>
            </div>

            <div class="card">
                <h3>Jumlah Peminjam</h3>
                <h2>{{ $totalPeminjam }}</h2>
            </div>

        </div>

        <div class="menu">
            <h3>Menu Pengelolaan</h3>

            <a href="{{ route('peralatan.index') }}">
                Kelola Data Peralatan
            </a>

            <a href="{{ route('peralatan.create') }}">
                + Tambah Peralatan
            </a>
        </div>

    </div>

</body>
</html>
