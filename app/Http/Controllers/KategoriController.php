<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class KategoriController extends Controller
{
    // 1. Tampilkan semua data
    public function index()
    {
        // MELAMPIRKAN TOKEN SAAT MENGAMBIL DATA
        $response = Http::withToken(session('api_token'))->get('http://localhost:8000/api/kategori');
        $kategori = $response->json()['data'] ?? [];

        return view('kategori.index', compact('kategori'));
    }

    // 2. Form tambah data
    public function create()
    {
        return view('kategori.create');
    }

    // 3. Proses simpan data baru
    public function store(Request $request)
    {
        $response = Http::withToken(session('api_token'))->post("http://localhost:8000/api/kategori", [
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        if ($response->successful()) {
            return redirect('/kategori')->with('success', 'Kategori baru berhasil ditambahkan!');
        }
        
        return back()->with('error', 'Gagal menambahkan kategori. Pastikan server Backend berjalan.');
    }
    // 4. Form edit data
    public function edit($id)
    {
        // MELAMPIRKAN TOKEN SAAT MENGAMBIL DATA SPESIFIK
        $response = Http::withToken(session('api_token'))->get("http://localhost:8000/api/kategori/{$id}");
        $kategori = $response->json()['data'] ?? null;

        if (!$kategori) {
            return redirect('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('kategori.edit', compact('kategori'));
    }

    // 5. Proses perbarui data
    public function update(Request $request, $id)
    {
        // MELAMPIRKAN TOKEN SAAT MENGUBAH DATA
        $response = Http::withToken(session('api_token'))->put("http://localhost:8000/api/kategori/{$id}", [
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        if ($response->successful()) {
            return redirect('/kategori')->with('success', 'Data Kategori berhasil diperbarui!');
        }
        return back()->with('error', 'Gagal memperbarui kategori.');
    }

    // 6. Proses hapus data
    public function destroy($id)
    {
        // MELAMPIRKAN TOKEN SAAT MENGHAPUS DATA
        $response = Http::withToken(session('api_token'))->delete("http://localhost:8000/api/kategori/{$id}");

        if ($response->successful()) {
            return redirect('/kategori')->with('success', 'Kategori berhasil dihapus!');
        }
        return back()->with('error', 'Gagal menghapus kategori. Data mungkin sedang digunakan oleh tabel Barang.');
    }
}