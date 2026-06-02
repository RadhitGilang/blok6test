<?php

namespace App\Http\Controllers;

use App\Models\Pengguna; // Pastikan nama Model kamu sudah benar (Pengguna / User)
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    /**
     * Menampilkan daftar pengguna (Hanya Lihat Saja).
     */
    public function index()
    {
        // Ambil semua data pengguna dari database
        $penggunas = Pengguna::all();

        // Kirim data ke halaman blade (folder: resources/views/pengguna/index.blade.php)
        return view('data_pengguna', compact('penggunas'));
    }
}