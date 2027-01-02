<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AfkirLot extends Model
{
    use HasFactory;

    protected $table = 'afkir_lots';

    protected $fillable = [
        'lot_id',
        'user_id',
        'tanggal_afkir',
        'jumlah_afkir',
        'alasan_kerusakan',
        'catatan',
    ];

    protected $casts = [
        'tanggal_afkir' => 'date:Y-m-d',
        'jumlah_afkir' => 'float',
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
