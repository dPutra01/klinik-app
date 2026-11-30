<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PoliklinikController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\KunjunganController;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('poliklinik', PoliklinikController::class)
        ->except('show')
        ->parameters(['poliklinik' => 'poliklinik']);

    Route::resource('pasien', PasienController::class)
        ->except('show')
        ->parameters(['pasien' => 'pasien']);

    Route::resource('dokter', App\Http\Controllers\DokterController::class)
        ->except('show')
        ->parameters(['dokter' => 'dokter']);
    Route::resource('kunjungan', KunjunganController::class)
    ->except('show')
    ->parameters(['kunjungan' => 'kunjungan']);
});