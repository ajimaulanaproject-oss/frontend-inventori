<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data dari API
        $barang = Http::get('http://localhost:8000/api/barang')->json()['data'] ?? [];
        $kategori = Http::get('http://localhost:8000/api/kategori')->json()['data'] ?? [];

        // Hitung jumlahnya
        $totalBarang = count($barang);
        $totalKategori = count($kategori);

        return view('dashboard.index', compact('totalBarang', 'totalKategori', 'barang'));
    }
}