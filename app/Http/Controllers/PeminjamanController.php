<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengguna;
use App\Models\Peralatan;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjamans = Peminjaman::with(['pengguna', 'peralatan'])->get();

        return view('data_peminjaman', compact('peminjamans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penggunas = Pengguna::all();
        $peralatans = Peralatan::all();

        return view(
            'tambah_peminjaman',
            compact('penggunas', 'peralatans')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pengguna_id' => 'required',
            'peralatan_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        Peminjaman::create([
            'pengguna_id' => $request->pengguna_id,
            'peralatan_id' => $request->peralatan_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah_pinjam' => $request->jumlah_pinjam,
        ]);

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peminjamans = Peminjaman::with([
            'pengguna',
            'peralatan'
        ])->findOrFail($id);

        return view(
            'detail_peminjaman',
            compact('peminjamans')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peminjamans = Peminjaman::findOrFail($id);

        $penggunas = Pengguna::all();
        $peralatans = Peralatan::all();

        return view(
            'edit_data_peminjaman',
            compact(
                'peminjamans',
                'penggunas',
                'peralatans'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'pengguna_id' => 'required',
            'peralatan_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        $peminjamans = Peminjaman::findOrFail($id);

        $peminjamans->update([
            'pengguna_id' => $request->pengguna_id,
            'peralatan_id' => $request->peralatan_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah_pinjam' => $request->jumlah_pinjam,
        ]);

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peminjamans = Peminjaman::findOrFail($id);

        $peminjamans->delete();

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }
}