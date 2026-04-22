<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Middleware\CekLogin;

// 1. Rute yang TIDAK DIKUNCI (Bisa diakses siapa saja)
Route::get('/login', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Rute yang DIKUNCI (Wajib Login)
Route::middleware([CekLogin::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index']); // Berubah jadi Dashboard
    Route::get('/kategori', [KategoriController::class, 'index']); // Kategori dipindah ke /kategori
    Route::get('/barang', [BarangController::class, 'index']);
    
    Route::get('/barang-masuk', [BarangMasukController::class, 'index']);
    Route::post('/barang-masuk', [BarangMasukController::class, 'store']);
    
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index']);
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store']);
    
    Route::get('/logout', [AuthController::class, 'logout']);
});