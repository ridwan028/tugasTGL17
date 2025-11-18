<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DistribusiController;

Route::get('/', [BarangController::class, 'index'])->middleware('auth');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->name('login.store');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});

Route::resource('/barang', BarangController::class);
Route::get('/barang-search', [BarangController::class, 'search'])->name('barang.search');
Route::get('/barang-pagination', [BarangController::class, 'pagination'])->name('barang.pagination');

Route::resource('/distribusi', DistribusiController::class);
Route::get('/distribusi-search', [DistribusiController::class, 'search'])->name('distribusi.search');
Route::get('/distribusi-pagination', [DistribusiController::class, 'pagination'])->name('distribusi.pagination');



