<?php

use App\Http\Controllers\BerandaPertanianController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaPertanianController::class, 'index'])->name('beranda.pertanian');
