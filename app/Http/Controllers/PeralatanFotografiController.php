<?php

namespace App\Http\Controllers;

use App\Models\PeralatanFotografi;
use Illuminate\Http\Request;

class PeralatanFotografiController extends Controller
{
    public function index()
    {
        $peralatan = PeralatanFotografi::latest()->get();

        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required|unique:peralatan_fotografis,kode_alat',
            'nama_alat' => 'required',
            'kategori' => 'required',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required',
        ]);

        PeralatanFotografi::create($request->all());

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil ditambahkan!');
    }

    public function edit(PeralatanFotografi $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, PeralatanFotografi $peralatan)
    {
        $request->validate([
            'kode_alat' => 'required|unique:peralatan_fotografis,kode_alat,' . $peralatan->id,
            'nama_alat' => 'required',
            'kategori' => 'required',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required',
        ]);

        $peralatan->update($request->all());

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil diperbarui!');
    }

    public function destroy(PeralatanFotografi $peralatan)
    {
        $peralatan->delete();

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil dihapus!');
    }
}