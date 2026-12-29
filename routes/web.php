
<?php

use App\Http\Controllers\BerandaPertanianController;
use App\Http\Controllers\ExpiredController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaPertanianController::class, 'index'])->name('beranda.pertanian');
