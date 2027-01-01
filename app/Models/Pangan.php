<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pangan extends Model
{
    use HasFactory;

    protected $table = 'pangans';

    protected $fillable = [
        'kode_pangan',
        'nama_pangan',
        'kategori',
        'satuan',
        'masa_simpan_standar_hari',
    ];

    protected $casts = [
        'masa_simpan_standar_hari' => 'integer',
    ];

    public function lots(): HasMany
    {
        return $this->hasMany(Lot::class);
    }
}
