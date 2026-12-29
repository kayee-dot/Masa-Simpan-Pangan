<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lot extends Model
{
    protected $table = 'lots';

    protected $fillable = [
        'nama_barang',
        'kode_lot',
        'tanggal_masuk',
        'tanggal_kedaluwarsa',
        'jumlah_awal',
        'stok_tersisa',
        'satuan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_kedaluwarsa' => 'date',
            'jumlah_awal' => 'integer',
            'stok_tersisa' => 'integer',
        ];
    }
}