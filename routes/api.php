
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LotApiController;

Route::get('/lots', [LotApiController::class, 'index']);
Route::post('/lots', [LotApiController::class, 'store']);
Route::get('/lots/{id}', [LotApiController::class, 'show']);
Route::put('/lots/{id}', [LotApiController::class, 'update']);
Route::delete('/lots/{id}', [LotApiController::class, 'destroy']);
