<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}