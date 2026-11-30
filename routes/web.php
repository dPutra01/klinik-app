<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PoliklinikController;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('poliklinik', PoliklinikController::class)
        ->except('show')
        ->parameters(['poliklinik' => 'poliklinik']);
});