<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lot;
use App\Models\PengeluaranLot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PengeluaranLotController extends Controller
{
    public function index(): JsonResponse
    {
        $riwayat = PengeluaranLot::with(['lot.pangan', 'lot.gudang', 'user'])
            ->orderByDesc('tanggal_keluar')
            ->orderByDesc('id')
            ->get()
            ->map(fn (PengeluaranLot $item) => [
                'id' => $item->id,
                'lot_id' => $item->lot_id,
                'kode_lot' => $item->lot?->kode_lot,
                'nama_pangan' => $item->lot?->pangan?->nama_pangan,
                'satuan' => $item->lot?->pangan?->satuan ?? 'kg',
                'nama_gudang' => $item->lot?->gudang?->nama_gudang,
                'tanggal_keluar' => $item->tanggal_keluar?->format('Y-m-d'),
                'jumlah_keluar' => (float) $item->jumlah_keluar,
                'tujuan_distribusi' => $item->tujuan_distribusi,
                'catatan' => $item->catatan,
                'petugas' => $item->user?->name ?? '-',
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Riwayat pengeluaran stok berhasil dimuat.',
            'data' => $riwayat,
            'errors' => null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'lot_id' => ['required', 'exists:lots,id'],
            'tanggal_keluar' => ['required', 'date'],
            'jumlah_keluar' => ['required', 'numeric'],
            'tujuan_distribusi' => ['nullable', 'string', 'max:150'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi input pengeluaran stok gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        $input = $validator->validated();

        try {
            $hasil = DB::transaction(function () use ($input, $request) {
                $lot = Lot::lockForUpdate()->with('pangan')->findOrFail($input['lot_id']);
                $jumlahKeluar = (float) $input['jumlah_keluar'];

                if ($jumlahKeluar <= 0) {
                    throw ValidationException::withMessages([
                        'jumlah_keluar' => ['Jumlah keluar harus lebih besar dari 0.'],
                    ]);
                }

                if ($lot->hitungSisaHari() < 0) {
                    throw ValidationException::withMessages([
                        'lot_id' => ['Lot sudah kedaluwarsa/busuk dan tidak boleh didistribusikan. Gunakan menu Afkir.'],
                    ]);
                }

                if ($jumlahKeluar > (float) $lot->stok_tersisa) {
                    throw ValidationException::withMessages([
                        'jumlah_keluar' => ["Jumlah keluar ({$jumlahKeluar}) melebihi stok tersisa ({$lot->stok_tersisa})."],
                    ]);
                }

                $pengeluaran = PengeluaranLot::create([
                    'lot_id' => $lot->id,
                    'user_id' => $request->user()->id,
                    'tanggal_keluar' => $input['tanggal_keluar'],
                    'jumlah_keluar' => $jumlahKeluar,
                    'tujuan_distribusi' => $input['tujuan_distribusi'] ?? null,
                    'catatan' => $input['catatan'] ?? null,
                ]);

                $lot->stok_tersisa = (float) $lot->stok_tersisa - $jumlahKeluar;
                $lot->save();

                return [
                    'pengeluaran' => $pengeluaran,
                    'stok_tersisa_terbaru' => (float) $lot->stok_tersisa,
                ];
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Pengeluaran stok FEFO berhasil dicatat.',
                'data' => $hasil,
                'errors' => null,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => collect($e->errors())->flatten()->first() ?? 'Pengeluaran stok ditolak.',
                'data' => null,
                'errors' => $e->errors(),
            ], 422);
        }
    }
}
