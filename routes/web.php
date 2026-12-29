<?php

use App\Http\Controllers\BerandaPertanianController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaPertanianController::class, 'index'])->name('beranda.pertanian');

Route::get('/stok-barang', function () {
    return view('stok_barang');
})->name('stok.index');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak.index');

Route::get('/expired', function () {
    return view('expired');
})->name('expired.index');

Route::get('/profil-petani', function () {
    return view('profil_petani');
})->name('profil_petani.index');
