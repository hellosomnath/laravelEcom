<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// frontend
Route::get('/', [FrontendController::class, 'index']);
Route::get('/product-details/{product}', [FrontendController::class, 'productDetails']);
Route::post('/cart/add', [FrontendController::class, 'add_to_cart']);
Route::get('/cart', [FrontendController::class, 'cart']);
Route::get('/cart/delete/{id}', [FrontendController::class, 'cart_delete']);
Route::get('/cart/incr/{id}/{qty}', [FrontendController::class, 'cart_incr']);
Route::get('/cart/decr/{id}/{qty}', [FrontendController::class, 'cart_decr']);
Route::get('/checkout', [FrontendController::class, 'checkout']);

// admin
Route::get('admin', [AdminController::class, 'login']);
Route::get('admin/login', [AdminController::class, 'login'])->name('login');
Route::post('admin/signin', [AdminController::class, 'signin']);
Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->middleware('auth');
Route::get('admin/logout', [AdminController::class, 'logout'])->middleware('auth');

// Admin Products
Route::get('admin/manage-products', [ProductController::class, 'index'])->middleware('auth');
Route::get('admin/product/create', [ProductController::class, 'create'])->middleware('auth');
Route::post('admin/product/create', [ProductController::class, 'store'])->middleware('auth');
Route::get('admin/product/edit/{product}', [ProductController::class, 'edit'])->middleware('auth');
Route::put('admin/product/edit/{product}', [ProductController::class, 'update'])->middleware('auth');
Route::delete('admin/product/delete/{product}', [ProductController::class, 'delete'])->middleware('auth');