<?php

namespace App\Http\Controllers;

use App\Models\KomoditasPertanian;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaPertanianController extends Controller
{
    public function index(Request $request): View
    {
        $query = KomoditasPertanian::query();

        if ($request->filled('cari')) {
            $kata = $request->string('cari');
            $query->where(function ($q) use ($kata) {
                $q->where('nama_komoditas', 'like', "%{$kata}%")
                  ->orWhere('kelompok_tani', 'like', "%{$kata}%");
            });
        }

        if ($request->filled('status')) {
            match ($request->string('status')->toString()) {
                'kritis'  => $query->where('sisa_hari_simpan', '<=', 3),
                'waspada' => $query->whereBetween('sisa_hari_simpan', [4, 7]),
                'aman'    => $query->where('sisa_hari_simpan', '>', 7),
                default   => null,
            };
        }

        $komoditas = $query->orderBy('sisa_hari_simpan')->paginate(8)->withQueryString();

        $ringkasan = [
            'total_komoditas' => KomoditasPertanian::count(),
            'total_stok_kg'   => KomoditasPertanian::sum('stok_kg'),
            'stok_kritis'     => KomoditasPertanian::where('sisa_hari_simpan', '<=', 3)->count(),
            'nilai_estimasi'  => KomoditasPertanian::selectRaw('COALESCE(SUM(stok_kg * harga_per_kg), 0) AS total')->value('total'),
        ];

        return view('beranda.pertanian', compact('komoditas', 'ringkasan'));
    }
}
