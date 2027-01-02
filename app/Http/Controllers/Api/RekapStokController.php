<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AfkirLot;
use App\Models\Lot;
use App\Models\PengeluaranLot;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RekapStokController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bulan = (string) $request->query('bulan', Carbon::today()->format('Y-m'));
        $batasHari = max(0, (int) $request->query('batas_peringatan_hari', 7));

        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format bulan harus YYYY-MM.',
                'data' => null,
                'errors' => ['bulan' => ['Gunakan format YYYY-MM, misalnya 2027-01.']],
            ], 422);
        }

        [$tahun, $nomorBulan] = explode('-', $bulan);

        $semuaLot = Lot::with(['pangan', 'gudang'])
            ->orderBy('tanggal_kedaluwarsa', 'asc')
            ->get();

        $totalStokAktif = 0.0;
        $jumlahLotMendekati = 0;
        $jumlahLotKedaluwarsa = 0;
        $jumlahLotAman = 0;
        $rincianLot = [];

        foreach ($semuaLot as $lot) {
            $sisaHari = $lot->hitungSisaHari();
            $statusBusuk = $lot->tentukanStatusBusuk($batasHari);

            if ((float) $lot->stok_tersisa > 0) {
                $totalStokAktif += (float) $lot->stok_tersisa;

                if ($sisaHari < 0) {
                    $jumlahLotKedaluwarsa++;
                } elseif ($sisaHari <= $batasHari) {
                    $jumlahLotMendekati++;
                } else {
                    $jumlahLotAman++;
                }
            }

            $rincianLot[] = [
                'kode_lot' => $lot->kode_lot,
                'nama_pangan' => $lot->pangan?->nama_pangan,
                'kategori' => $lot->pangan?->kategori,
                'satuan' => $lot->pangan?->satuan ?? 'kg',
                'nama_gudang' => $lot->gudang?->nama_gudang,
                'tanggal_masuk' => $lot->tanggal_masuk?->format('Y-m-d'),
                'tanggal_kedaluwarsa' => $lot->tanggal_kedaluwarsa?->format('Y-m-d'),
                'jumlah_masuk' => (float) $lot->jumlah_masuk,
                'stok_tersisa' => (float) $lot->stok_tersisa,
                'sisa_hari' => $sisaHari,
                'status_busuk' => $statusBusuk,
            ];
        }

        // Total transaksi berdasarkan bulan YYYY-MM
        $totalMasuk = (float) Lot::whereYear('tanggal_masuk', $tahun)
            ->whereMonth('tanggal_masuk', $nomorBulan)
            ->sum('jumlah_masuk');

        $totalKeluar = (float) PengeluaranLot::whereYear('tanggal_keluar', $tahun)
            ->whereMonth('tanggal_keluar', $nomorBulan)
            ->sum('jumlah_keluar');

        $totalAfkir = (float) AfkirLot::whereYear('tanggal_afkir', $tahun)
            ->whereMonth('tanggal_afkir', $nomorBulan)
            ->sum('jumlah_afkir');

        return response()->json([
            'status' => 'success',
            'message' => "Rekap kondisi stok bulan {$bulan} berhasil dihitung.",
            'data' => [
                'bulan' => $bulan,
                'batas_peringatan_hari' => $batasHari,
                'ringkasan' => [
                    'total_stok_aktif' => round($totalStokAktif, 2),
                    'jumlah_lot_mendekati_busuk' => $jumlahLotMendekati,
                    'jumlah_lot_kedaluwarsa' => $jumlahLotKedaluwarsa,
                    'jumlah_lot_aman' => $jumlahLotAman,
                    'total_masuk_bulan' => round($totalMasuk, 2),
                    'total_keluar_bulan' => round($totalKeluar, 2),
                    'total_afkir_bulan' => round($totalAfkir, 2),
                ],
                'stok_per_lot' => $rincianLot,
            ],
            'errors' => null,
        ]);
    }
}
