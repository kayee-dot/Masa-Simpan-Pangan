<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lot;
use App\Models\RiwayatLot;
use Illuminate\Http\Request;

class LotApiController extends Controller
{
    
public function index(Request $request)
{
    $hariIni = now()->toDateString();
    $batasMendekati = now()->addDays(7)->toDateString();

    $lots = Lot::query()
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_lot', 'like', "%{$search}%");
            });
        })
        ->when($request->status, function ($query, $status) use ($hariIni, $batasMendekati) {
            if ($status === 'expired') {
                $query->whereDate('tanggal_kedaluwarsa', '<', $hariIni);
            } elseif ($status === 'mendekati') {
                $query->whereDate('tanggal_kedaluwarsa', '>=', $hariIni)
                      ->whereDate('tanggal_kedaluwarsa', '<=', $batasMendekati);
            } elseif ($status === 'aman') {
                $query->whereDate('tanggal_kedaluwarsa', '>', $batasMendekati);
            }
        })
        ->orderBy('tanggal_kedaluwarsa', 'asc')
        ->get();

    return response()->json([
        'success' => true,
        'message' => 'Data lot berhasil diambil.',
        'data' => $lots
    ]);
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_lot' => 'required|string|max:255|unique:lots,kode_lot',
            'tanggal_masuk' => 'required|date',
            'tanggal_kedaluwarsa' => 'required|date|after_or_equal:tanggal_masuk',
            'jumlah_awal' => 'required|integer|min:1',
            'stok_tersisa' => 'required|integer|min:0|lte:jumlah_awal',
            'satuan' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $lot = Lot::create($validated);

        RiwayatLot::create([
            'lot_id' => $lot->id,
            'kode_lot' => $lot->kode_lot,
            'nama_barang' => $lot->nama_barang,
            'aktivitas' => 'Ditambahkan',
            'keterangan' => 'Data lot ditambahkan melalui API.',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data lot berhasil ditambahkan.',
            'data' => $lot
        ], 201);
    }

    public function show($id)
    {
        $lot = Lot::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $lot
        ]);
    }

    public function update(Request $request, $id)
    {
        $lot = Lot::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_lot' => 'required|string|max:255|unique:lots,kode_lot,' . $id,
            'tanggal_masuk' => 'required|date',
            'tanggal_kedaluwarsa' => 'required|date|after_or_equal:tanggal_masuk',
            'jumlah_awal' => 'required|integer|min:1',
            'stok_tersisa' => 'required|integer|min:0|lte:jumlah_awal',
            'satuan' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $lot->update($validated);

        RiwayatLot::create([
            'lot_id' => $lot->id,
            'kode_lot' => $lot->kode_lot,
            'nama_barang' => $lot->nama_barang,
            'aktivitas' => 'Diperbarui',
            'keterangan' => 'Data lot diperbarui melalui API.',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data lot berhasil diperbarui.',
            'data' => $lot
        ]);
    }

    public function destroy($id)
    {
        $lot = Lot::findOrFail($id);

        RiwayatLot::create([
            'lot_id' => $lot->id,
            'kode_lot' => $lot->kode_lot,
            'nama_barang' => $lot->nama_barang,
            'aktivitas' => 'Dihapus',
            'keterangan' => 'Data lot dihapus melalui API.',
        ]);

        $lot->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data lot berhasil dihapus.'
        ]);
    }
}
