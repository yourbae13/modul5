<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;

Route::get('/form-tamu', [TamuController::class, 'form']);
Route::post('/simpan', [TamuController::class, 'simpan']);
Route::get('/daftar-tamu', [TamuController::class, 'daftar']);
