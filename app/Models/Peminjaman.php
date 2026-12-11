<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'nama_peminjam',
        'peralatan_fotografi_id',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    public function peralatan(): BelongsTo
    {
        return $this->belongsTo(
            PeralatanFotografi::class,
            'peralatan_fotografi_id'
        );
    }
}
