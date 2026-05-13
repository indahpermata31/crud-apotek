<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $pelanggans = Pelanggan::all();
    return view('pelanggan.index', compact('pelanggans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('pelanggan.create', compact('pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Models\Pelanggan::create([ 
        'nama' => $request->nama,
        'alamat' => $request->alamat,
        'no_telepon' => $request->no_telepon,
        ]);
        
        return redirect()->route('pelanggan.index')->with('Data Berhasil Ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        
        $pelanggan->update([
        'nama' => $request->nama,
        'alamat' => $request->alamat,
        'no_telepon' => $request->no_telepon,
        ]);
        
        return redirect()->route('pelanggan.index')->with('Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = \App\Models\Pelanggan::findOrFail($id);
        $data->delete();

        return redirect()->route('pelanggan.index')->with('Data berhasil dihapus');
    }
}
