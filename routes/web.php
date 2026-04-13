<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

Route::resource('items', App\Http\Controllers\ItemController::class);
Route::resource('market-prices', App\Http\Controllers\MarketPriceController::class);
Route::resource('loadouts', App\Http\Controllers\LoadoutController::class);
Route::get('loadouts/{loadout}/shopping', [App\Http\Controllers\LoadoutController::class, 'shopping'])->name('loadouts.shopping');
Route::get('/api/item-search', [App\Http\Controllers\LoadoutController::class, 'searchItems'])->name('items.search');
