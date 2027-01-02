<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gudang extends Model
{
    use HasFactory;

    protected $table = 'gudangs';

    protected $fillable = [
        'kode_gudang',
        'nama_gudang',
        'lokasi',
        'suhu_penyimpanan',
        'kapasitas_kg',
    ];

    protected $casts = [
        'kapasitas_kg' => 'float',
    ];

    public function lots(): HasMany
    {
        return $this->hasMany(Lot::class);
    }
}
