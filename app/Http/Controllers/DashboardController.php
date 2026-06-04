<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Mengambil data Barang dari Backend
        $responseBarang = Http::get('http://localhost:8000/api/barang');
        $barang = $responseBarang->json()['data'] ?? [];

        // Menghitung total barang unik yang ada
        $total_barang = count($barang);

        // 2. Mengambil data Kategori dari Backend
        $responseKategori = Http::get('http://localhost:8000/api/kategori');
        $kategori = $responseKategori->json()['data'] ?? [];

        // Menghitung total jenis kategori yang ada
        $total_kategori = count($kategori);

        // Mengirim semua data asli ini ke halaman view dashboard
        return view('dashboard.index', compact('barang', 'total_barang', 'total_kategori'));
    }
}