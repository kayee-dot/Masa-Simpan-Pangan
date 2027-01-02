<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPetani extends Model
{
    protected $table = 'profil_petani';

    protected $fillable = [
        'nama_lengkap',
        'alamat',
        'nomor_telepon',
        'jenis_kelamin',
        'jenis_komoditas',
        'lama_bertani',
    ];
}