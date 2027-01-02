@extends('layouts.patani')

@section('title', 'Stok Barang - Patani')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 judul-patani mb-1">Modul Stok Barang Hasil Panen</h1>
        <p class="text-secondary mb-0">Pilih salah satu dari 6 layanan pengelolaan stok di bawah ini.</p>
    </div>
    <span class="badge badge-aman px-3 py-2">
        Mode Akses: {{ auth()->user()->adalahPetugas() ? 'Petugas (Akses Penuh)' : 'Pimpinan (Read-Only)' }}
    </span>
</div>

@php
    $daftarMenuStok = [
        [
            'rute' => 'stok.daftar',
            'ikon' => 'bi-card-list',
            'judul' => '1. Daftar Stok Hasil Panen',
            'deskripsi' => 'Lihat semua lot, pencarian, filter kategori/gudang/status, serta edit & hapus lot.',
            'warna' => 'var(--patani-iced-denim)',
            'teks' => '#FFFFFF',
        ],
        [
            'rute' => 'stok.masuk',
            'ikon' => 'bi-box-arrow-in-down',
            'judul' => '2. Catat Stok Masuk',
            'deskripsi' => 'Form penerimaan hasil panen per lot dengan validasi tanggal & jumlah masuk.',
            'warna' => 'var(--patani-pistachio)',
            'teks' => '#1E293B',
        ],
        [
            'rute' => 'stok.detektor',
            'ikon' => 'bi-exclamation-triangle-fill',
            'judul' => '3. Detektor & Pengingat Pembusukan',
            'deskripsi' => 'Filter batas peringatan hari, banner notifikasi, dan pengelompokan warna otomatis.',
            'warna' => '#F59E0B',
            'teks' => '#1E293B',
        ],
        [
            'rute' => 'stok.keluar',
            'ikon' => 'bi-truck',
            'judul' => '4. Pengeluaran Stok / FEFO',
            'deskripsi' => 'Distribusi per lot urut First Expired, First Out dengan proteksi stok & kedaluwarsa.',
            'warna' => 'var(--patani-iced-denim)',
            'teks' => '#FFFFFF',
        ],
        [
            'rute' => 'stok.afkir',
            'ikon' => 'bi-trash3-fill',
            'judul' => '5. Tindakan Afkir / Barang Busuk',
            'deskripsi' => 'Catat pemusnahan stok rusak/kedaluwarsa dan kurangi stok tersisa otomatis.',
            'warna' => '#DC2626',
            'teks' => '#FFFFFF',
        ],
        [
            'rute' => 'stok.rekap',
            'ikon' => 'bi-bar-chart-line-fill',
            'judul' => '6. Rekap & Laporan Kondisi Stok',
            'deskripsi' => 'Ringkasan bulanan stok aktif, lot kritis, total masuk, keluar, dan afkir.',
            'warna' => 'var(--patani-pistachio)',
            'teks' => '#1E293B',
        ],
    ];
@endphp

<div class="row g-4">
    @foreach ($daftarMenuStok as $menu)
    <div class="col-md-6 col-lg-4">
        <a href="{{ route($menu['rute']) }}" class="kartu-patani kartu-menu-stok p-4 d-flex flex-column h-100">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
                 style="width: 54px; height: 54px; background-color: {{ $menu['warna'] }}; color: {{ $menu['teks'] }};">
                <i class="bi {{ $menu['ikon'] }} fs-4"></i>
            </div>
            <h2 class="h5 fw-bold mb-2">{{ $menu['judul'] }}</h2>
            <p class="text-secondary small mb-3 flex-grow-1">{{ $menu['deskripsi'] }}</p>
            <div class="fw-semibold small" style="color: var(--patani-iced-denim);">
                Buka halaman <i class="bi bi-arrow-right ms-1"></i>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endsection
