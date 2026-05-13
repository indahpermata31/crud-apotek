<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Obat;

class DetailTransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $detail_transaksis = DetailTransaksi::with('pelanggan', 'obat')->get(); 
        // return view('detail_transaksi.index', compact('detail_transaksis'));

        $detail_transaksis = DetailTransaksi::with('pelanggan', 'obat')->get();
        return view('detail_transaksi.index', compact('detail_transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $detail_transaksis = DetailTransaksi::all();
        $pelanggans = Pelanggan::all(); 
        $obats = Obat::all(); 
        
        return view('detail_transaksi.create', compact('detail_transaksis', 'pelanggans', 'obats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // \App\Models\DetailTransaksi::create([
        //     'transaksi_id' => $request->transaksi_id,
        //     'obat_id' => $request->obat_id,
        //     'tanggal' => $request->tanggal,
        //     'qty' => $request->qty,
        //     'subtotal' => $request->subtotal,
        // ]);
        
        // return redirect()->route('detail_transaksi.index')->with('Data Berhasil Ditambah');

    $obat = \App\Models\Obat::findOrFail($request->obat_id);

    // 2. Hitung subtotal otomatis (Harga Obat x Qty)
    $subtotal = $obat->harga * $request->qty;

    \App\Models\DetailTransaksi::create([
        'pelanggan_id' => $request->pelanggan_id,
        'obat_id'      => $request->obat_id,
        'tanggal'      => $request->tanggal,
        'qty'          => $request->qty,
        'subtotal'     => $subtotal, 
    ]);

    return redirect()->route('detail_transaksi.index')->with('success', 'Data Berhasil Ditambah');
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
        $obat = \App\Models\Obat::findOrFail($id);
        $kategoris = \App\Models\Kategori::all();
        
        return view('obat.edit', compact('obat', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $detail_transaksis = \App\Models\DetailTransaksi::findOrFail($id);

        $subtotal = $obat->harga * $request->qty;
        
        $detail_transaksis->update([
            'pelanggan_id' => $request->pelanggan_id,
            'obat_id'      => $request->obat_id,
            'tanggal'      => $request->tanggal,
            'qty'          => $request->qty,
            'subtotal'     => $subtotal, 
        ]);
        
        return redirect()->route('detail_transaksi.index')->with('Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = \App\Models\DetailTransaksi::findOrFail($id);
        $data->delete();

        return redirect()->route('detail_transaksi.index')->with('Data berhasil dihapus');
    }
}
