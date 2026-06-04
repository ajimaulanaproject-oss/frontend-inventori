<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Middleware\CekLogin;

// ---> INI DIA POSISI YANG BENAR UNTUK "USE" <---
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\KeuanganController;

// 1. Rute yang TIDAK DIKUNCI (Bisa diakses siapa saja)
Route::get('/login', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Rute yang DIKUNCI (Wajib Login)
Route::middleware([CekLogin::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index']); // Halaman Utama Dashboard
    
    // ==========================================
    // RUTE KATEGORI
    // ==========================================
    Route::get('/kategori', [KategoriController::class, 'index']);
    Route::get('/kategori/create', [KategoriController::class, 'create']);
    Route::post('/kategori', [KategoriController::class, 'store']);
    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit']);
    Route::put('/kategori/{id}', [KategoriController::class, 'update']);
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']);

    // ==========================================
    // RUTE BARANG
    // ==========================================
    Route::get('/barang', [BarangController::class, 'index']);
    Route::get('/barang/create', [BarangController::class, 'create']);
    Route::post('/barang', [BarangController::class, 'store']);
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit']);
    Route::put('/barang/{id}', [BarangController::class, 'update']);
    Route::delete('/barang/{id}', [BarangController::class, 'destroy']);
    
    // ==========================================
    // RUTE TRANSAKSI BARANG
    // ==========================================
    Route::get('/barang-masuk', [BarangMasukController::class, 'index']);
    Route::post('/barang-masuk', [BarangMasukController::class, 'store']);
    
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index']);
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store']);
    
    // ==========================================
    // RUTE MASTER SUPPLIER & KEUANGAN
    // ==========================================
    Route::get('/supplier', [SupplierController::class, 'index']);
    Route::post('/supplier', [SupplierController::class, 'store']);

    Route::get('/keuangan', [KeuanganController::class, 'index']);
    
    // ==========================================
    // RUTE LOGOUT
    // ==========================================
    Route::get('/logout', [AuthController::class, 'logout']);
});