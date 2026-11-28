<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index');
});

Route::get('/produk', [ProductController::class, 'index']);
Route::get('/detail-produk', [ProductController::class, 'show']);
Route::get('/detail-produk/{slug}', [ProductController::class, 'show']);

Route::get('/kategori-produk', [CategoryController::class, 'index']);

Route::get('/keranjang', function () {
    return view('keranjang');
});

Route::get('/checkout', function () {
    return view('checkout');
});

Route::get('/konfirmasi', function () {
    return view('konfirmasi');
});

Route::get('/pesanan', function () {
    return view('pesanan');
});

Route::get('/detail-pesanan', function () {
    return view('detail-pesanan');
});

Route::get('/login', [AccountController::class, 'index']);
Route::post('/login', [AccountController::class, 'login']);
Route::post('/register', [AccountController::class, 'register']);
Route::post('/logout', [AccountController::class, 'logout']);

Route::get('/garansi', function () {
    return view('garansi');
});

Route::get('/gallery', function () {
    return view('gallery');
});

Route::get('/tim-balap', function () {
    return view('gallery');
});

Route::get('/lokasi', function () {
    return view('lokasi');
});

Route::get('/dukungan-ahm', function () {
    return view('dukungan-ahm');
});

Route::get('/api/categories', [CategoryController::class, 'list']);
Route::get('/api/products', [ProductController::class, 'list']);
Route::get('/api/products/detail', [ProductController::class, 'detail']);

// ========================================
// API KERANJANG BELANJA
// ========================================

Route::prefix('api/cart')->controller(CartController::class)->group(function () {
    Route::get('/', 'index')->name('cart.index');
    Route::post('/add', 'add')->name('cart.add');
    Route::post('/update', 'update')->name('cart.update');
    Route::post('/delete', 'delete')->name('cart.delete');
});