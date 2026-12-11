<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeralatanFotografiController;
use App\Models\PeralatanFotografi;
use App\Models\Peminjaman;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $totalPeralatan = PeralatanFotografi::count();
        $totalStok = PeralatanFotografi::sum('stok');
        $totalKategori = PeralatanFotografi::distinct()->count('kategori');
        $totalPeminjam = Peminjaman::distinct()->count('nama_peminjam');

        return view('dashboard', compact(
            'totalPeralatan',
            'totalStok',
            'totalKategori',
            'totalPeminjam'
        ));
    })->name('dashboard');

    Route::resource('peralatan', PeralatanFotografiController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
