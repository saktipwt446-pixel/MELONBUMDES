<?php

use App\Http\Controllers\AdminCommentController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminStokController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/melon/{melon}', [KatalogController::class, 'show'])->name('melon.show');
Route::get('/produk/{slug}', [KatalogController::class, 'showBySlug'])->name('produk.show');
Route::post('/produk/{slug}/komentar', [KatalogController::class, 'storeComment'])->name('produk.comments.store');
Route::get('/keranjang', [KatalogController::class, 'cart'])->name('cart.index');
Route::post('/keranjang', [KatalogController::class, 'addToCart'])->name('cart.store');

Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin');
Route::get('/admin/products/create', [AdminProdukController::class, 'create'])->name('admin.products.create');
Route::get('/admin/products/{produk}/edit', [AdminProdukController::class, 'edit'])->name('admin.products.edit');
Route::resource('/admin/produk', AdminProdukController::class)
    ->parameters(['produk' => 'produk'])
    ->except(['show'])
    ->names('admin.produk');
Route::resource('/admin/stok', AdminStokController::class)
    ->except(['create', 'show'])
    ->names('admin.stok');
Route::get('/admin/komentar', [AdminCommentController::class, 'index'])->name('admin.comments.index');
Route::get('/admin/orders', [OrderController::class, 'index'])->name('orders.index');
Route::patch('/admin/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
Route::patch('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
Route::patch('/admin/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
Route::delete('/admin/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
Route::get('/admin/reports', [ReportController::class, 'index'])->name('reports.index');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
