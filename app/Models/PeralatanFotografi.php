<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeralatanFotografi extends Model
{
    protected $table = 'peralatan_fotografis';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'harga_sewa',
        'stok',
        'kondisi',
    ];
}