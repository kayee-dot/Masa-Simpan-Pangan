<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lot;
use App\Models\Pangan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LotController extends Controller
{
    private function formatLot(Lot $lot, int $batasHari = 7): array
    {
        $sisaHari = $lot->hitungSisaHari();

        return [
            'id' => $lot->id,
            'pangan_id' => $lot->pangan_id,
            'gudang_id' => $lot->gudang_id,
            'kode_lot' => $lot->kode_lot,
            'nama_pangan' => $lot->pangan?->nama_pangan ?? $lot->nama_barang,
            'kategori' => $lot->pangan?->kategori,
            'satuan' => $lot->pangan?->satuan ?? $lot->satuan ?? 'kg',
            'nama_gudang' => $lot->gudang?->nama_gudang,
            'tanggal_panen' => $lot->tanggal_panen?->format('Y-m-d'),
            'tanggal_masuk' => $lot->tanggal_masuk?->format('Y-m-d'),
            'tanggal_kedaluwarsa' => $lot->tanggal_kedaluwarsa?->format('Y-m-d'),
            'jumlah_masuk' => (float) ($lot->jumlah_masuk ?? $lot->jumlah_awal ?? 0),
            'stok_tersisa' => (float) $lot->stok_tersisa,
            'kondisi_awal' => $lot->kondisi_awal ?? 'Baik',
            'catatan' => $lot->catatan ?? $lot->keterangan,
            'sisa_hari' => $sisaHari,
            'status_busuk' => $lot->tentukanStatusBusuk($batasHari),
            'updated_at' => $lot->updated_at?->toDateTimeString(),
        ];
    }

    public function index(Request $request): JsonResponse
    {
        $batasHari = max(0, (int) $request->query('batas_peringatan_hari', 7));
        $kataKunci = trim((string) $request->query('cari', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $gudangId = $request->query('gudang_id');
        $statusFilter = trim((string) $request->query('status', ''));
        $hanyaTersedia = filter_var($request->query('tersedia', false), FILTER_VALIDATE_BOOLEAN);

        $query = Lot::with(['pangan', 'gudang'])
            ->orderBy('tanggal_kedaluwarsa', 'asc')
            ->orderBy('id', 'asc');

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('kode_lot', 'like', "%{$kataKunci}%")
                    ->orWhere('nama_barang', 'like', "%{$kataKunci}%")
                    ->orWhereHas('pangan', function ($qp) use ($kataKunci) {
                        $qp->where('nama_pangan', 'like', "%{$kataKunci}%");
                    });
            });
        }

        if ($kategori !== '') {
            $query->whereHas('pangan', fn ($q) => $q->where('kategori', $kategori));
        }

        if (! empty($gudangId)) {
            $query->where('gudang_id', $gudangId);
        }

        if ($hanyaTersedia) {
            $query->where('stok_tersisa', '>', 0);
        }

        $daftarLot = $query->get()
            ->map(fn (Lot $lot) => $this->formatLot($lot, $batasHari));

        if ($statusFilter !== '') {
            $daftarLot = $daftarLot->filter(
                fn (array $item) => $item['status_busuk'] === $statusFilter
            )->values();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar lot stok hasil panen berhasil dimuat.',
            'data' => $daftarLot->values(),
            'errors' => null,
        ]);
    }

    public function show(Lot $lot, Request $request): JsonResponse
    {
        $batasHari = max(0, (int) $request->query('batas_peringatan_hari', 7));
        $lot->load(['pangan', 'gudang']);

        return response()->json([
            'status' => 'success',
            'message' => 'Detail lot stok berhasil dimuat.',
            'data' => $this->formatLot($lot, $batasHari),
            'errors' => null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pangan_id' => ['required', 'exists:pangans,id'],
            'gudang_id' => ['required', 'exists:gudangs,id'],
            'kode_lot' => ['required', 'string', 'max:50', 'unique:lots,kode_lot'],
            'tanggal_panen' => ['required', 'date'],
            'tanggal_masuk' => ['required', 'date'],
            'tanggal_kedaluwarsa' => ['required', 'date', 'after:tanggal_masuk'],
            'jumlah_masuk' => ['required', 'numeric', 'gt:0'],
            'kondisi_awal' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'kode_lot.unique' => 'Kode lot sudah digunakan. Gunakan kode lot yang unik.',
            'tanggal_kedaluwarsa.after' => 'Tanggal kedaluwarsa harus lebih besar dari tanggal masuk.',
            'jumlah_masuk.gt' => 'Jumlah masuk harus lebih dari 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi penerimaan stok masuk gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        $dataValid = $validator->validated();
        $pangan = Pangan::findOrFail($dataValid['pangan_id']);

        $lotBaru = DB::transaction(function () use ($dataValid, $pangan, $request) {
            return Lot::create([
                ...$dataValid,
                'user_id' => $request->user()->id,
                'nama_barang' => $pangan->nama_pangan,
                'jumlah_awal' => (int) $dataValid['jumlah_masuk'],
                'stok_tersisa' => $dataValid['jumlah_masuk'],
                'satuan' => $pangan->satuan ?? 'kg',
                'keterangan' => $dataValid['catatan'] ?? null,
            ]);
        });

        $lotBaru->load(['pangan', 'gudang']);

        return response()->json([
            'status' => 'success',
            'message' => 'Stok masuk hasil panen berhasil dicatat.',
            'data' => $this->formatLot($lotBaru),
            'errors' => null,
        ], 201);
    }

    public function update(Request $request, Lot $lot): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pangan_id' => ['required', 'exists:pangans,id'],
            'gudang_id' => ['required', 'exists:gudangs,id'],
            'kode_lot' => ['required', 'string', 'max:50', Rule::unique('lots', 'kode_lot')->ignore($lot->id)],
            'tanggal_panen' => ['required', 'date'],
            'tanggal_masuk' => ['required', 'date'],
            'tanggal_kedaluwarsa' => ['required', 'date', 'after:tanggal_masuk'],
            'kondisi_awal' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_kedaluwarsa.after' => 'Tanggal kedaluwarsa harus lebih besar dari tanggal masuk.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi perubahan lot gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        $dataValid = $validator->validated();
        $pangan = Pangan::findOrFail($dataValid['pangan_id']);

        DB::transaction(function () use ($lot, $dataValid, $pangan) {
            $lot->update([
                ...$dataValid,
                'nama_barang' => $pangan->nama_pangan,
                'satuan' => $pangan->satuan ?? 'kg',
                'keterangan' => $dataValid['catatan'] ?? null,
            ]);
        });

        $lot->load(['pangan', 'gudang']);

        return response()->json([
            'status' => 'success',
            'message' => 'Data lot berhasil diperbarui.',
            'data' => $this->formatLot($lot),
            'errors' => null,
        ]);
    }

    public function destroy(Lot $lot): JsonResponse
    {
        DB::transaction(function () use ($lot) {
            $lot->delete();
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Lot stok berhasil dihapus.',
            'data' => null,
            'errors' => null,
        ]);
    }
}
