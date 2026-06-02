<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{

    protected $fillable = [
        'nama_peralatan',
        'kategori',
        'jumlah_stok',
        'kondisi',
    ];

    public function peminjamans()
{
    return $this->hasMany(Peminjaman::class, 'peralatan_id');
}
}
