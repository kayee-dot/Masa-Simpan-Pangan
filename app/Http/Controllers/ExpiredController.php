<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\RiwayatLot;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExpiredController extends Controller
{
    public function index(Request $request)
{
    $today = Carbon::today();

    // Mengambil seluruh data lot untuk menghitung ringkasan
    $allLots = Lot::orderBy('tanggal_kedaluwarsa', 'asc')->get();

    // Mengambil kata pencarian
    $search = $request->search;

    // Mencari berdasarkan nama barang atau kode lot
    $statusFilter = $request->status;

$lots = Lot::when($search, function ($query, $search) {
    $query->where(function ($q) use ($search) {
        $q->where('nama_barang', 'like', "%{$search}%")
          ->orWhere('kode_lot', 'like', "%{$search}%");
    });
})
->when($statusFilter, function ($query, $statusFilter) use ($today) {

    if ($statusFilter == 'aman') {
        $query->whereDate('tanggal_kedaluwarsa', '>', $today->copy()->addDays(7));
    } elseif ($statusFilter == 'mendekati') {
        $query->whereDate('tanggal_kedaluwarsa', '>=', $today)
              ->whereDate('tanggal_kedaluwarsa', '<=', $today->copy()->addDays(7));
    } elseif ($statusFilter == 'expired') {
        $query->whereDate('tanggal_kedaluwarsa', '<', $today);
    }

})
->orderBy('tanggal_kedaluwarsa', 'asc')
->get();

    $totalLot = $allLots->count();

    $mendekati = $allLots->filter(function ($lot) use ($today) {
        $sisaHari = $today->diffInDays(
            Carbon::parse($lot->tanggal_kedaluwarsa),
            false
        );

        return $sisaHari >= 0 && $sisaHari <= 7;
    })->count();

    $expired = $allLots->filter(function ($lot) use ($today) {
        return Carbon::parse($lot->tanggal_kedaluwarsa)->lt($today);
    })->count();

    $aman = $totalLot - $mendekati - $expired;
    // Menentukan notifikasi berdasarkan kondisi lot
if ($expired > 0) {
    $jenisPeringatan = 'expired';
    $pesanPeringatan = "Perhatian! Terdapat {$expired} lot yang sudah kedaluwarsa.";
} elseif ($mendekati > 0) {
    $jenisPeringatan = 'mendekati';
    $pesanPeringatan = "Peringatan! Terdapat {$mendekati} lot yang akan kedaluwarsa dalam 7 hari.";
} else {
    $jenisPeringatan = 'aman';
    $pesanPeringatan = 'Semua lot masih dalam kondisi aman.';
}

    return view('expired.index', compact(
        'lots',
        'totalLot',
        'aman',
        'mendekati',
        'expired',
        'search',
        'statusFilter',
        'jenisPeringatan',
        'pesanPeringatan'
    ));
}

    public function create()
    {
        return view('expired.create');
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
        'keterangan' => 'Data lot baru berhasil ditambahkan.',
    ]);

    return redirect()
        ->route('expired.index')
        ->with('success', 'Data lot berhasil ditambahkan.');
}
    public function show($id)
    {
        $lot = Lot::findOrFail($id);

        $today = Carbon::today();

        $tanggalExpired = Carbon::parse($lot->tanggal_kedaluwarsa);

        $sisaHari = (int) $today->diffInDays($tanggalExpired, false);

        if ($sisaHari < 0) {
            $status = 'Expired';
        } elseif ($sisaHari <= 7) {
            $status = 'Mendekati Expired';
        } else {
            $status = 'Aman';
        }

        return view('expired.detail', compact(
            'lot',
            'sisaHari',
            'status'
        ));
    }
    public function edit($id)
    {
        $lot = Lot::findOrFail($id);

        return view('expired.edit', compact('lot'));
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
        'keterangan' => 'Data lot berhasil diperbarui.',
    ]);

    return redirect()
        ->route('expired.index')
        ->with('success', 'Data lot berhasil diperbarui.');
}

    public function destroy($id)
{
    $lot = Lot::findOrFail($id);

    RiwayatLot::create([
        'lot_id' => $lot->id,
        'kode_lot' => $lot->kode_lot,
        'nama_barang' => $lot->nama_barang,
        'aktivitas' => 'Dihapus',
        'keterangan' => 'Data lot telah dihapus dari daftar stok.',
    ]);

    $lot->delete();

    return redirect()
        ->route('expired.index')
        ->with('success', 'Data lot berhasil dihapus.');
}
public function riwayat()
{
    $riwayat = RiwayatLot::orderBy('created_at', 'desc')->get();

    return view('expired.riwayat', compact('riwayat'));
}
public function eksporRiwayat()
{
    $riwayat = RiwayatLot::orderBy('created_at', 'desc')->get();

    $namaFile = 'riwayat-lot-' . date('Y-m-d') . '.csv';

    return response()->streamDownload(function () use ($riwayat) {

        $file = fopen('php://output', 'w');

        // Mendukung karakter UTF-8 di Microsoft Excel
        fwrite($file, "\xEF\xBB\xBF");

        // Header tabel
        fputcsv($file, [
            'No',
            'Kode Lot',
            'Nama Barang',
            'Aktivitas',
            'Keterangan',
            'Tanggal dan Waktu'
        ], ';', '"', '');

        // Isi data riwayat
        foreach ($riwayat as $index => $item) {
            fputcsv($file, [
                $index + 1,
                $item->kode_lot ?? '-',
                $item->nama_barang,
                $item->aktivitas,
                $item->keterangan ?? '-',
                $item->created_at->format('d/m/Y H:i')
            ], ';', '"', '');
        }

        fclose($file);

    }, $namaFile, [
        'Content-Type' => 'text/csv; charset=UTF-8',
    ]);
}
}

