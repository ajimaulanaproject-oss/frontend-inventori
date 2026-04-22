<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // Wajib dipanggil untuk mengambil API

class KategoriController extends Controller
{
    public function index()
    {
        // 1. "Menembak" API Lumen
        $response = Http::get('http://localhost:8000/api/kategori');
        
        // 2. Mengambil isi datanya
        $kategori = $response->json()['data'];

        // 3. Mengirim data ke tampilan (View)
        return view('kategori.index', compact('kategori'));
    }
}