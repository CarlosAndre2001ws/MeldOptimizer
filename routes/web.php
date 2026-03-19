<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

Route::resource('items', App\Http\Controllers\ItemController::class);
Route::resource('materia', App\Http\Controllers\MateriaController::class);
Route::resource('market-prices', App\Http\Controllers\MarketPriceController::class);
