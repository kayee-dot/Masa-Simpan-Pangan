<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatLot extends Model
{
    protected $table = 'riwayat_lots';

    protected $fillable = [
        'lot_id',
        'kode_lot',
        'nama_barang',
        'aktivitas',
        'keterangan',
    ];
}