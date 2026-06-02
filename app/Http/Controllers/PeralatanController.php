<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peralatans = Peralatan::all();

        return view('data_peralatan', compact('peralatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tambah_peralatan');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_peralatan' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi' => 'required',
        ]);

        Peralatan::create([
            'nama_peralatan' => $request->nama_peralatan,
            'kategori' => $request->kategori,
            'jumlah_stok' => $request->jumlah_stok,
            'kondisi' => $request->kondisi,
        ]);

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peralatan = Peralatan::findOrFail($id);

        return view('detail_peralatan', compact('peralatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peralatan = Peralatan::findOrFail($id);

        return view('edit_data_peralatan', compact('peralatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_peralatan' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi' => 'required',
        ]);

        $peralatan = Peralatan::findOrFail($id);

        $peralatan->update([
            'nama_peralatan' => $request->nama_peralatan,
            'kategori' => $request->kategori,
            'jumlah_stok' => $request->jumlah_stok,
            'kondisi' => $request->kondisi,
        ]);

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peralatan = Peralatan::findOrFail($id);

        $peralatan->delete();

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil dihapus');
    }
}