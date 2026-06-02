<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Pengguna::create([
            'nama' => 'Ahmad Fauzan',
            'kelas' => 'XI',
            'jurusan' => 'PPLG 1',
            'no_hp' => '081234567890',
        ]);

        \App\Models\Pengguna::create([
            'nama' => 'Rizky Pratama',
            'kelas' => 'XI',
            'jurusan' => 'PPLG 2',
            'no_hp' => '081234567891',
        ]);

        \App\Models\Pengguna::create([
            'nama' => 'Dinda Putri',
            'kelas' => 'XI',
            'jurusan' => 'PPLG 1',
            'no_hp' => '081234567892',
        ]);
    }
}
