<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BarangController extends Controller
{
    public function index()
    {
        // Menembak API Barang di Lumen
        $response = Http::get('http://localhost:8000/api/barang');
        
        // Mengambil datanya (jika kosong, kembalikan array kosong agar tidak error)
        $barang = $response->json()['data'] ?? [];

        return view('barang.index', compact('barang'));
    }
}