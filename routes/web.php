<?php

use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/melon/{melon}', [KatalogController::class, 'show'])->name('melon.show');
