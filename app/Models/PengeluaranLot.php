<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengeluaranLot extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran_lots';

    protected $fillable = [
        'lot_id',
        'user_id',
        'tanggal_keluar',
        'jumlah_keluar',
        'tujuan_distribusi',
        'catatan',
    ];

    protected $casts = [
        'tanggal_keluar' => 'date:Y-m-d',
        'jumlah_keluar' => 'float',
    ];

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
