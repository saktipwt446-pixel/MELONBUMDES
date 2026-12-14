<?php

use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/melon/{melon}', [KatalogController::class, 'show'])->name('melon.show');
Route::get('/produk/{slug}', [KatalogController::class, 'showBySlug'])->name('produk.show');
Route::post('/produk/{slug}/komentar', [KatalogController::class, 'storeComment'])->name('produk.comments.store');
Route::get('/keranjang', [KatalogController::class, 'cart'])->name('cart.index');
Route::post('/keranjang', [KatalogController::class, 'addToCart'])->name('cart.store');

Route::get('/admin', fn () => redirect()->route('admin.produk.index'))->name('admin');
Route::get('/admin/products/create', [AdminProdukController::class, 'create'])->name('admin.products.create');
Route::get('/admin/products/{produk}/edit', [AdminProdukController::class, 'edit'])->name('admin.products.edit');
Route::resource('/admin/produk', AdminProdukController::class)
    ->parameters(['produk' => 'produk'])
    ->except(['show'])
    ->names('admin.produk');
