<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PoliklinikController;
<<<<<<< HEAD
use App\Http\Controllers\DokterController;
=======
>>>>>>> 55c03ad878bb6fae364038e9db37da7be7350e16
use App\Http\Controllers\PasienController;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('poliklinik', PoliklinikController::class)
        ->except('show')
        ->parameters(['poliklinik' => 'poliklinik']);

<<<<<<< HEAD
    Route::resource('dokter', DokterController::class)
        ->except('show')
        ->parameters(['dokter' => 'dokter']);
=======
>>>>>>> 55c03ad878bb6fae364038e9db37da7be7350e16
    Route::resource('pasien', PasienController::class)
        ->except('show')
        ->parameters(['pasien' => 'pasien']);
});