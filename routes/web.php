<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DetailTransaksiController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('obat', ObatController::class);
Route::put('/obat/{id}', [ObatController::class, 'update'])->name('obat.update');

Route::resource('pelanggan', PelangganController::class);
Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');

Route::resource('transaksi', TransaksiController::class);
Route::put('/transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');

Route::resource('detail_transaksi', DetailTransaksiController::class);
Route::put('/detail_transaksi/{id}', [DetailTransaksiController::class, 'update'])->name('detail_transaksi.update');