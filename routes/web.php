
<?php

use App\Http\Controllers\BerandaPertanianController;
use App\Http\Controllers\ExpiredController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaPertanianController::class, 'index'])->name('beranda.pertanian');

Route::get('/stok-barang', fn () => redirect()->to(route('beranda.pertanian').'#komoditas'))
    ->name('stok.index');

Route::get('/kontak', fn () => redirect()->route('beranda.pertanian'))
    ->name('kontak.index');

Route::get('/profil-petani', fn () => redirect()->route('beranda.pertanian'))
    ->name('profil_petani.index');

Route::get('/expired/riwayat/ekspor', [ExpiredController::class, 'eksporRiwayat'])
    ->name('expired.ekspor');

Route::get('/expired/riwayat', [ExpiredController::class, 'riwayat'])
    ->name('expired.riwayat');

Route::resource('expired', ExpiredController::class);
