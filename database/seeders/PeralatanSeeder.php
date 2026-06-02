<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeralatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Peralatan::create([
            'nama_peralatan' => 'Laptop',
            'kategori' => 'Elektronik',
            'jumlah_stok' => 10,
            'kondisi' => 'Baik',
        ]);

        \App\Models\Peralatan::create([
            'nama_peralatan' => 'Mouse Logitech',
            'kategori' => 'Elektronik',
            'jumlah_stok' => 15,
            'kondisi' => 'Baik',
        ]);

        \App\Models\Peralatan::create([
            'nama_peralatan' => 'Keyboard Mechanical',
            'kategori' => 'Elektronik',
            'jumlah_stok' => 8,
            'kondisi' => 'Rusak',
        ]);

        \App\Models\Peralatan::create([
            'nama_peralatan' => 'Proyektor Epson',
            'kategori' => 'Elektronik',
            'jumlah_stok' => 5,
            'kondisi' => 'Baik',
        ]);
    }
}
