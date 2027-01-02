<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AfkirLot;
use App\Models\Lot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AfkirLotController extends Controller
{
    public function index(): JsonResponse
    {
        $riwayat = AfkirLot::with(['lot.pangan', 'lot.gudang', 'user'])
            ->orderByDesc('tanggal_afkir')
            ->orderByDesc('id')
            ->get()
            ->map(fn (AfkirLot $item) => [
                'id' => $item->id,
                'lot_id' => $item->lot_id,
                'kode_lot' => $item->lot?->kode_lot,
                'nama_pangan' => $item->lot?->pangan?->nama_pangan,
                'satuan' => $item->lot?->pangan?->satuan ?? 'kg',
                'nama_gudang' => $item->lot?->gudang?->nama_gudang,
                'tanggal_afkir' => $item->tanggal_afkir?->format('Y-m-d'),
                'jumlah_afkir' => (float) $item->jumlah_afkir,
                'alasan_kerusakan' => $item->alasan_kerusakan,
                'catatan' => $item->catatan,
                'petugas' => $item->user?->name ?? '-',
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Riwayat afkir barang busuk berhasil dimuat.',
            'data' => $riwayat,
            'errors' => null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'lot_id' => ['required', 'exists:lots,id'],
            'tanggal_afkir' => ['required', 'date'],
            'jumlah_afkir' => ['required', 'numeric'],
            'alasan_kerusakan' => ['required', 'string', 'max:150'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi input tindakan afkir gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        $input = $validator->validated();

        try {
            $hasil = DB::transaction(function () use ($input, $request) {
                $lot = Lot::lockForUpdate()->findOrFail($input['lot_id']);
                $jumlahAfkir = (float) $input['jumlah_afkir'];

                if ($jumlahAfkir <= 0) {
                    throw ValidationException::withMessages([
                        'jumlah_afkir' => ['Jumlah afkir harus lebih besar dari 0.'],
                    ]);
                }

                if ($jumlahAfkir > (float) $lot->stok_tersisa) {
                    throw ValidationException::withMessages([
                        'jumlah_afkir' => ["Jumlah afkir ({$jumlahAfkir}) melebihi stok tersisa ({$lot->stok_tersisa})."],
                    ]);
                }

                $afkir = AfkirLot::create([
                    'lot_id' => $lot->id,
                    'user_id' => $request->user()->id,
                    'tanggal_afkir' => $input['tanggal_afkir'],
                    'jumlah_afkir' => $jumlahAfkir,
                    'alasan_kerusakan' => $input['alasan_kerusakan'],
                    'catatan' => $input['catatan'] ?? null,
                ]);

                $lot->stok_tersisa = (float) $lot->stok_tersisa - $jumlahAfkir;
                $lot->save();

                return [
                    'afkir' => $afkir,
                    'stok_tersisa_terbaru' => (float) $lot->stok_tersisa,
                ];
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Tindakan afkir berhasil dicatat dan stok tersisa telah dikurangi.',
                'data' => $hasil,
                'errors' => null,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => collect($e->errors())->flatten()->first() ?? 'Tindakan afkir ditolak.',
                'data' => null,
                'errors' => $e->errors(),
            ], 422);
        }
    }
}
