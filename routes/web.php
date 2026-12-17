<?php

use App\Http\Controllers\PesananController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/pesan', [PesananController::class, 'create'])->name('pesan.create');
Route::get('/pesan/kota/{id}', [PesananController::class, 'kota'])->name('pesan.kota');
Route::view('/api-explorer', 'api-explorer')->name('api.explorer');
