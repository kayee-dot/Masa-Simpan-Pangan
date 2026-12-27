<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomoditasPertanian extends Model
{
    protected $fillable = [
        'nama_komoditas',
        'kelompok_tani',
        'stok_kg',
        'harga_per_kg',
        'sisa_hari_simpan',
        'tanggal_panen',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_panen' => 'date',
        ];
    }

    public function getStatusSimpanAttribute(): string
    {
        if ($this->sisa_hari_simpan <= 3) {
            return 'Kritis';
        }

        if ($this->sisa_hari_simpan <= 7) {
            return 'Waspada';
        }

        return 'Aman';
    }
}
