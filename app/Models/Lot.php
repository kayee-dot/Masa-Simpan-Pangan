<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lot extends Model
{
    use HasFactory;

    protected $table = 'lots';

    protected $fillable = [
        'pangan_id',
        'gudang_id',
        'user_id',
        'nama_barang',
        'kode_lot',
        'tanggal_panen',
        'tanggal_masuk',
        'tanggal_kedaluwarsa',
        'jumlah_awal',
        'jumlah_masuk',
        'stok_tersisa',
        'satuan',
        'kondisi_awal',
        'keterangan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_panen' => 'date:Y-m-d',
            'tanggal_masuk' => 'date:Y-m-d',
            'tanggal_kedaluwarsa' => 'date:Y-m-d',
            'jumlah_awal' => 'integer',
            'jumlah_masuk' => 'float',
            'stok_tersisa' => 'float',
        ];
    }

    public function pangan(): BelongsTo
    {
        return $this->belongsTo(Pangan::class);
    }

    public function gudang(): BelongsTo
    {
        return $this->belongsTo(Gudang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pengeluaranLots(): HasMany
    {
        return $this->hasMany(PengeluaranLot::class);
    }

    public function afkirLots(): HasMany
    {
        return $this->hasMany(AfkirLot::class);
    }

    // Menghitung sisa hari sampai kedaluwarsa (negatif jika sudah lewat)
    public function hitungSisaHari(): int
    {
        $hariIni = Carbon::today();
        $tanggalExp = Carbon::parse($this->tanggal_kedaluwarsa)->startOfDay();

        return (int) $hariIni->diffInDays($tanggalExp, false);
    }

    // Menentukan status pembusukan berdasarkan batas peringatan hari
    public function tentukanStatusBusuk(int $batasPeringatanHari = 7): string
    {
        $sisaHari = $this->hitungSisaHari();

        if ($sisaHari < 0) {
            return 'Kedaluwarsa/Busuk';
        }

        if ($sisaHari <= $batasPeringatanHari) {
            return 'Mendekati Busuk';
        }

        return 'Aman';
    }
}