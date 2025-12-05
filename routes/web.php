<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');

Route::get('/order', [OrderController::class, 'index'])->name('order.index');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');

// Halaman statis
Route::view('/vip', 'vip')->name('vip');
Route::view('/about', 'about')->name('about');
Route::view('/career', 'career')->name('career');
Route::view('/download-app', 'download-app')->name('download.app');
