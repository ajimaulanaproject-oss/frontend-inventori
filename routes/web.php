<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Middleware\CekLogin;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\KeuanganController;

// ==========================================
// 1. RUTE PENGATUR LALU LINTAS (Di Luar Penjaga)
// ==========================================
Route::get('/', function () {
    // Jika pengguna sudah login, langsung persilakan masuk ke Dashboard
    if (session()->has('api_token')) {
        return redirect('/dashboard');
    }
    
    // Jika belum login, arahkan ke halaman login secara DIAM-DIAM (tanpa pesan error)
    return redirect('/login');
});

// ==========================================
// 2. RUTE LOGIN (Di Luar Penjaga)
// ==========================================
Route::get('/login', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);

// ==========================================
// 3. RUTE YANG DIKUNCI (Wajib Login / Di Dalam Penjaga)
// ==========================================
Route::middleware([CekLogin::class])->group(function () {
    
    // Halaman Utama Dashboard (Sekarang dipindah ke /dashboard)
    Route::get('/dashboard', [DashboardController::class, 'index']); 
    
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