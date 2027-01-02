<?php

namespace Database\Seeders;

use App\Models\AfkirLot;
use App\Models\Gudang;
use App\Models\Lot;
use App\Models\Pangan;
use App\Models\PengeluaranLot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
                if (class_exists(LotSeeder::class)) {
            $this->call([
                LotSeeder::class,
            ]);
        }


        $hariIni = Carbon::today();

        $petugas = User::updateOrCreate(
            ['email' => 'petugas@patani.id'],
            [
                'name' => 'Petugas Gudang Patani',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pimpinan@patani.id'],
            [
                'name' => 'Pimpinan Operasional Patani',
                'password' => Hash::make('password123'),
                'role' => 'pimpinan',
            ]
        );

        $tomat = Pangan::updateOrCreate(
            ['kode_pangan' => 'PGN-001'],
            ['nama_pangan' => 'Tomat Merah Segar', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'masa_simpan_standar_hari' => 10]
        );
        $cabai = Pangan::updateOrCreate(
            ['kode_pangan' => 'PGN-002'],
            ['nama_pangan' => 'Cabai Merah Keriting', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'masa_simpan_standar_hari' => 7]
        );
        $bawang = Pangan::updateOrCreate(
            ['kode_pangan' => 'PGN-003'],
            ['nama_pangan' => 'Bawang Merah Brebes', 'kategori' => 'Bumbu', 'satuan' => 'kg', 'masa_simpan_standar_hari' => 30]
        );
        $mangga = Pangan::updateOrCreate(
            ['kode_pangan' => 'PGN-004'],
            ['nama_pangan' => 'Mangga Harum Manis', 'kategori' => 'Buah', 'satuan' => 'kg', 'masa_simpan_standar_hari' => 12]
        );

        $gudangUtama = Gudang::updateOrCreate(
            ['kode_gudang' => 'GDG-01'],
            ['nama_gudang' => 'Gudang Utama Panen A', 'lokasi' => 'Blok Barat, Jl. Tani Raya', 'suhu_penyimpanan' => '24°C - 27°C', 'kapasitas_kg' => 5000]
        );
        $gudangDingin = Gudang::updateOrCreate(
            ['kode_gudang' => 'GDG-02'],
            ['nama_gudang' => 'Cold Storage B', 'lokasi' => 'Blok Timur, Ruang Pendingin', 'suhu_penyimpanan' => '4°C - 8°C', 'kapasitas_kg' => 2500]
        );

        // Kasus uji P04 Lot 1: sisa 3 hari (Mendekati Busuk pada batas 7 hari)
        $lot1 = Lot::updateOrCreate(
            ['kode_lot' => 'LOT-P04-001'],
            [
                'pangan_id' => $cabai->id,
                'gudang_id' => $gudangDingin->id,
                'user_id' => $petugas->id,
                'nama_barang' => $cabai->nama_pangan,
                'tanggal_panen' => $hariIni->copy()->subDays(5)->toDateString(),
                'tanggal_masuk' => $hariIni->copy()->subDays(4)->toDateString(),
                'tanggal_kedaluwarsa' => $hariIni->copy()->addDays(3)->toDateString(),
                'jumlah_awal' => 120,
                'jumlah_masuk' => 120,
                'stok_tersisa' => 100,
                'satuan' => $cabai->satuan,
                'kondisi_awal' => 'Baik',
                'keterangan' => 'Kasus uji P04 Lot 1: sisa simpan 3 hari.',
                'catatan' => 'Kasus uji P04 Lot 1: sisa simpan 3 hari.',
            ]
        );

        // Kasus uji P04 Lot 2: sisa 10 hari (Aman pada batas 7 hari)
        Lot::updateOrCreate(
            ['kode_lot' => 'LOT-P04-002'],
            [
                'pangan_id' => $tomat->id,
                'gudang_id' => $gudangDingin->id,
                'user_id' => $petugas->id,
                'nama_barang' => $tomat->nama_pangan,
                'tanggal_panen' => $hariIni->copy()->subDays(1)->toDateString(),
                'tanggal_masuk' => $hariIni->copy()->toDateString(),
                'tanggal_kedaluwarsa' => $hariIni->copy()->addDays(10)->toDateString(),
                'jumlah_awal' => 200,
                'jumlah_masuk' => 200,
                'stok_tersisa' => 200,
                'satuan' => $tomat->satuan,
                'kondisi_awal' => 'Baik',
                'keterangan' => 'Kasus uji P04 Lot 2: sisa simpan 10 hari.',
                'catatan' => 'Kasus uji P04 Lot 2: sisa simpan 10 hari.',
            ]
        );

        // Lot tambahan Aman (sisa 21 hari)
        Lot::updateOrCreate(
            ['kode_lot' => 'LOT-AMN-003'],
            [
                'pangan_id' => $bawang->id,
                'gudang_id' => $gudangUtama->id,
                'user_id' => $petugas->id,
                'nama_barang' => $bawang->nama_pangan,
                'tanggal_panen' => $hariIni->copy()->subDays(3)->toDateString(),
                'tanggal_masuk' => $hariIni->copy()->subDays(2)->toDateString(),
                'tanggal_kedaluwarsa' => $hariIni->copy()->addDays(21)->toDateString(),
                'jumlah_awal' => 300,
                'jumlah_masuk' => 300,
                'stok_tersisa' => 250,
                'satuan' => $bawang->satuan,
                'kondisi_awal' => 'Baik',
                'keterangan' => 'Stok kering kualitas ekspor.',
                'catatan' => 'Stok kering kualitas ekspor.',
            ]
        );

        // Lot kedaluwarsa (sisa -2 hari)
        $lotExp = Lot::updateOrCreate(
            ['kode_lot' => 'LOT-EXP-001'],
            [
                'pangan_id' => $mangga->id,
                'gudang_id' => $gudangUtama->id,
                'user_id' => $petugas->id,
                'nama_barang' => $mangga->nama_pangan,
                'tanggal_panen' => $hariIni->copy()->subDays(14)->toDateString(),
                'tanggal_masuk' => $hariIni->copy()->subDays(12)->toDateString(),
                'tanggal_kedaluwarsa' => $hariIni->copy()->subDays(2)->toDateString(),
                'jumlah_awal' => 80,
                'jumlah_masuk' => 80,
                'stok_tersisa' => 30,
                'satuan' => $mangga->satuan,
                'kondisi_awal' => 'Sedang',
                'keterangan' => 'Lot melewati masa simpan, menunggu tindakan afkir.',
                'catatan' => 'Lot melewati masa simpan, menunggu tindakan afkir.',
            ]
        );

        if (PengeluaranLot::count() === 0) {
            PengeluaranLot::create([
                'lot_id' => $lot1->id,
                'user_id' => $petugas->id,
                'tanggal_keluar' => $hariIni->copy()->subDay()->toDateString(),
                'jumlah_keluar' => 20,
                'tujuan_distribusi' => 'Pasar Induk Kramat Jati',
                'catatan' => 'Distribusi prioritas FEFO.',
            ]);
        }

        if (AfkirLot::count() === 0) {
            AfkirLot::create([
                'lot_id' => $lotExp->id,
                'user_id' => $petugas->id,
                'tanggal_afkir' => $hariIni->copy()->toDateString(),
                'jumlah_afkir' => 15,
                'alasan_kerusakan' => 'Buah terlalu lunak dan berjamur setelah kedaluwarsa.',
                'catatan' => 'Afkir tahap awal hasil inspeksi pagi.',
            ]);
        }
    }
}
