<?php

use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\RingkasanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/melon/{melon}', [KatalogController::class, 'show'])->name('melon.show');
Route::get('/produk/{slug}', [KatalogController::class, 'showBySlug'])->name('produk.show');
Route::post('/produk/{slug}/komentar', [KatalogController::class, 'storeComment'])->name('produk.comments.store');
Route::get('/keranjang', [KatalogController::class, 'cart'])->name('cart.index');
Route::post('/keranjang', [KatalogController::class, 'addToCart'])->name('cart.store');
Route::patch('/keranjang/{melon}', [KatalogController::class, 'updateCart'])->name('cart.update');
Route::delete('/keranjang/{melon}', [KatalogController::class, 'removeFromCart'])->name('cart.destroy');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/admin', fn () => redirect()->route('admin.produk.index'))->name('admin');
Route::get('/admin/ringkasan', [RingkasanController::class, 'index'])->name('admin.ringkasan');
Route::get('/admin/products/create', [AdminProdukController::class, 'create'])->name('admin.products.create');
Route::get('/admin/products/{produk}/edit', [AdminProdukController::class, 'edit'])->name('admin.products.edit');
Route::resource('/admin/produk', AdminProdukController::class)
    ->parameters(['produk' => 'produk'])
    ->except(['show'])
    ->names('admin.produk');

Route::get('/admin/komentar', [KomentarController::class, 'index'])->name('admin.komentar');
Route::get('/admin/komentar/create', [KomentarController::class, 'create'])->name('admin.komentar.create');
Route::post('/admin/komentar', [KomentarController::class, 'store'])->name('admin.komentar.store');
Route::get('/admin/komentar/{komentar}/edit', [KomentarController::class, 'edit'])->name('admin.komentar.edit');
Route::patch('/admin/komentar/{komentar}', [KomentarController::class, 'update'])->name('admin.komentar.update');
Route::get('/admin/komentar/{komentar}/reply', [KomentarController::class, 'replyForm'])->name('admin.komentar.reply');
Route::patch('/admin/komentar/{komentar}/reply', [KomentarController::class, 'reply'])->name('admin.komentar.reply.update');
Route::patch('/admin/komentar/{komentar}/visibility', [KomentarController::class, 'toggleVisibility'])->name('admin.komentar.visibility');
Route::get('/admin/komentar/{komentar}/confirm-delete', [KomentarController::class, 'confirmDelete'])->name('admin.komentar.confirm-delete');
Route::delete('/admin/komentar/{komentar}', [KomentarController::class, 'destroy'])->name('admin.komentar.destroy');

// AUTHENTICATION
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');