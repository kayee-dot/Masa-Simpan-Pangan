<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DetektorBusukController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $batasHari = max(0, (int) $request->query('batas_peringatan_hari', 7));

        $daftarLotAktif = Lot::with(['pangan', 'gudang'])
            ->where('stok_tersisa', '>', 0)
            ->orderBy('tanggal_kedaluwarsa', 'asc')
            ->get();

        $kedaluwarsa = [];
        $mendekatiBusuk = [];
        $aman = [];

        foreach ($daftarLotAktif as $lot) {
            $sisaHari = $lot->hitungSisaHari();
            $statusBusuk = $lot->tentukanStatusBusuk($batasHari);

            $baris = [
                'id' => $lot->id,
                'kode_lot' => $lot->kode_lot,
                'nama_pangan' => $lot->pangan?->nama_pangan,
                'kategori' => $lot->pangan?->kategori,
                'satuan' => $lot->pangan?->satuan ?? 'kg',
                'nama_gudang' => $lot->gudang?->nama_gudang,
                'tanggal_kedaluwarsa' => $lot->tanggal_kedaluwarsa?->format('Y-m-d'),
                'stok_tersisa' => (float) $lot->stok_tersisa,
                'sisa_hari' => $sisaHari,
                'status_busuk' => $statusBusuk,
            ];

            if ($sisaHari < 0) {
                $kedaluwarsa[] = $baris;
            } elseif ($sisaHari <= $batasHari) {
                $mendekatiBusuk[] = $baris;
            } else {
                $aman[] = $baris;
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Deteksi pembusukan stok berhasil dihitung.',
            'data' => [
                'batas_peringatan_hari' => $batasHari,
                'ringkasan' => [
                    'jumlah_kedaluwarsa' => count($kedaluwarsa),
                    'jumlah_mendekati_busuk' => count($mendekatiBusuk),
                    'jumlah_aman' => count($aman),
                    'perlu_peringatan' => (count($kedaluwarsa) + count($mendekatiBusuk)) > 0,
                ],
                'kelompok' => [
                    'kedaluwarsa' => $kedaluwarsa,
                    'mendekati_busuk' => $mendekatiBusuk,
                    'aman' => $aman,
                ],
            ],
            'errors' => null,
        ]);
    }
}
