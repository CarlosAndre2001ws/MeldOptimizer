<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\MateriaController::class, 'index'])->name('index');
Route::get('{server}/{id}/', [App\Http\Controllers\MateriaController::class, 'prices'])->name('prices');
