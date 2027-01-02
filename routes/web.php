<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaPertanianController;
use App\Http\Controllers\ExpiredController;
use App\Http\Controllers\ProfilPetaniController;
use Illuminate\Support\Facades\Route;

// Beranda utama milik kelompok (tetap utuh)
Route::get('/', [BerandaPertanianController::class, 'index'])->name('beranda.pertanian');

// Autentikasi Login & Logout untuk modul Stok Barang
Route::get('/login', [AuthController::class, 'tampilkanLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman terproteksi login (Petugas & Pimpinan)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Modul Stok Barang (6 objek klik / sub-menu)
    Route::prefix('stok-barang')->name('stok.')->group(function () {
        Route::get('/', fn () => view('stok.index'))->name('index');
        Route::get('/daftar', fn () => view('stok.daftar'))->name('daftar');
        Route::get('/masuk', fn () => view('stok.masuk'))->name('masuk');
        Route::get('/detektor-busuk', fn () => view('stok.detektor-busuk'))->name('detektor');
        Route::get('/keluar', fn () => view('stok.keluar'))->name('keluar');
        Route::get('/afkir', fn () => view('stok.afkir'))->name('afkir');
        Route::get('/rekap', fn () => view('stok.rekap'))->name('rekap');
    });
});

// Route placeholder milik kelompok (tetap utuh)
Route::get('/kontak', fn () => redirect()->route('beranda.pertanian'))
    ->name('kontak.index');

Route::prefix('profil-petani')->name('profil_petani.')->group(function () {
    Route::get('/', [ProfilPetaniController::class, 'index'])->name('index');
    Route::get('/tambah', [ProfilPetaniController::class, 'create'])->name('tambah');
    Route::post('/', [ProfilPetaniController::class, 'store'])->name('simpan');
    Route::get('/{id}', [ProfilPetaniController::class, 'show'])->name('detail');
    Route::get('/{id}/edit', [ProfilPetaniController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ProfilPetaniController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProfilPetaniController::class, 'destroy'])->name('hapus');
});

// Modul Monitoring Expired milik kelompok (tetap utuh)
Route::get('/expired/riwayat/ekspor', [ExpiredController::class, 'eksporRiwayat'])
    ->name('expired.ekspor');

Route::get('/expired/riwayat', [ExpiredController::class, 'riwayat'])
    ->name('expired.riwayat');

Route::resource('expired', ExpiredController::class);
