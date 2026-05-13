<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pelanggan;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis = Transaksi::with('pelanggan')->get(); 
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $transaksis = Transaksi::all();
        // $transaksi = Transaksi::find($id);
        $pelanggans = Pelanggan::all(); 
        
        return view('transaksi.create', compact('transaksis', 'pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Models\Transaksi::create([
            'pelanggan_id' => $request->pelanggan_id,
            'total_harga' => $request->total_harga,
            'tanggal' => $request->tanggal,
        ]);
        
        return redirect()->route('transaksi.index')->with('Data Berhasil Ditambah');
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
        $transaksi = Transaksi::findOrFail($id);
        // $transaksis = \App\Models\Transaksi::all();
        $pelanggans = \App\Models\Pelanggan::all();
        
        return view('transaksi.edit', compact('transaksi', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $transaksis = \App\Models\Transaksi::findOrFail($id);
        
        $transaksis->update([
            'pelanggan_id' => $request->pelanggan_id,
            'total_harga' => $request->total_harga,
            'tanggal' => $request->tanggal,
        ]);
        
        return redirect()->route('transaksi.index')->with('Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = \App\Models\Transaksi::findOrFail($id);
        $data->delete();

        return redirect()->route('transaksi.index')->with('Data berhasil dihapus');
    }
}
