<?php

use App\Http\Controllers\ContohController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\KelolaPenggunaController;
use App\Http\Controllers\RegistrasiController;

Route::get('/registrasi', [RegistrasiController::class, 'index'])->name('registrasi');
Route::post('/registrasi', [RegistrasiController::class, 'store'])->name('registrasi.store');

Route::get('/contoh', [ContohController::class, 'index'])->name('contoh');

use App\Http\Controllers\ArsipOpenController;
Route::get('/arsip_open', [ArsipOpenController::class, 'index'])->name('arsip_open');

use App\Http\Controllers\ArsipClosedController;
Route::get('/arsip_closed', [ArsipClosedController::class, 'index'])->name('arsip_closed');

use App\Http\Controllers\ArsipRisikoController;
Route::get('/arsip_risiko', [ArsipRisikoController::class, 'index'])->name('arsip_risiko');

use App\Http\Controllers\PenilaianController;
Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian');