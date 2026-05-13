<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'pelanggan_id',
        'total_harga',
        'tanggal',
    ];

    // public function transaksi()
    // {
    //     return $this->belongsTo(Transaksi::class, 'transaksi_id');
    // }
    
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

}
