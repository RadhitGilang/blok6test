<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'pengguna_id',
        'peralatan_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'jumlah_pinjam',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class);
    }

    public function peralatan()
    {
        return $this->belongsTo(Peralatan::class);
    }
}