<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ObatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('kategori.index');
});

Route::resource('kategori', KategoriController::class);
Route::resource('obat', ObatController::class);