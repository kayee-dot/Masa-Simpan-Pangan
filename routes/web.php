
<?php

use App\Http\Controllers\BerandaPertanianController;
use App\Http\Controllers\ExpiredController;
use Illuminate\Support\Facades\Route;

// Halaman utama Patani
Route::get('/', [BerandaPertanianController::class, 'index'])
    ->name('beranda.pertanian');

// Fitur Monitoring Expired
Route::get('/expired', [ExpiredController::class, 'index'])
    ->name('expired.index');

Route::get('/expired/create', [ExpiredController::class, 'create'])
    ->name('expired.create');

Route::post('/expired', [ExpiredController::class, 'store'])
    ->name('expired.store');

Route::get('/expired/riwayat', [ExpiredController::class, 'riwayat'])
    ->name('expired.riwayat');

Route::get('/expired/{id}/edit', [ExpiredController::class, 'edit'])
    ->name('expired.edit');

Route::get('/expired/{id}', [ExpiredController::class, 'show'])
    ->name('expired.show');

Route::put('/expired/{id}', [ExpiredController::class, 'update'])
    ->name('expired.update');

Route::delete('/expired/{id}', [ExpiredController::class, 'destroy'])
    ->name('expired.destroy');
