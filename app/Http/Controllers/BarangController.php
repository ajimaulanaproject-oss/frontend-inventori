<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BarangController extends Controller
{
    public function index()
    {
        // Menggunakan 127.0.0.1 agar tidak loading lama (timeout)
        $response = Http::get('http://127.0.0.1:8000/api/barang');
        $barang = $response->json()['data'] ?? [];

        return view('barang.index', compact('barang'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        // Ambil data kategori
        $responseKategori = Http::get('http://127.0.0.1:8000/api/kategori');
        $kategori = $responseKategori->json()['data'] ?? [];

        // Ambil data satuan dari API baru
        $responseSatuan = Http::get('http://127.0.0.1:8000/api/satuan');
        $satuan = $responseSatuan->json()['data'] ?? [];

        return view('barang.create', compact('kategori', 'satuan'));
    }

    // Memproses penyimpanan data barang baru
    public function store(Request $request)
    {
        $response = Http::post("http://127.0.0.1:8000/api/barang", [
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'stok'        => $request->stok,
            'satuan_id'   => $request->satuan_id // <-- INI YANG DIPERBAIKI
        ]);

        if ($response->successful()) {
            return redirect('/barang')->with('success', 'Data barang baru berhasil ditambahkan!');
        }
        return back()->with('error', 'Gagal menambahkan barang. Pastikan form terisi dengan benar.');
    }

    // INI DIA FUNGSI EDIT YANG DICARI SISTEM
    public function edit($id)
    {
        $responseBarang = Http::get("http://127.0.0.1:8000/api/barang/{$id}");
        $barang = $responseBarang->json()['data'] ?? null;

        $responseKategori = Http::get('http://127.0.0.1:8000/api/kategori');
        $kategori = $responseKategori->json()['data'] ?? [];

        // Ambil data satuan
        $responseSatuan = Http::get('http://127.0.0.1:8000/api/satuan');
        $satuan = $responseSatuan->json()['data'] ?? [];

        if (!$barang) {
            return redirect('/barang')->with('error', 'Data barang tidak ditemukan.');
        }

        return view('barang.edit', compact('barang', 'kategori', 'satuan'));
    }

    // INI FUNGSI UNTUK MENYIMPAN HASIL EDITAN
    public function update(Request $request, $id)
    {
        $response = Http::put("http://127.0.0.1:8000/api/barang/{$id}", [
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'stok'        => $request->stok,
            'satuan_id'   => $request->satuan_id // <-- INI YANG DIPERBAIKI
        ]);

        if ($response->successful()) {
            return redirect('/barang')->with('success', 'Data barang berhasil diperbarui!');
        }
        
        return back()->with('error', 'Gagal memperbarui data barang. Cek kembali isian Anda.');
    }

    // FUNGSI UNTUK MENGHAPUS BARANG
    public function destroy($id)
    {
        $response = Http::delete("http://127.0.0.1:8000/api/barang/{$id}");

        if ($response->successful()) {
            return redirect('/barang')->with('success', 'Data barang berhasil dihapus!');
        }
        
        return back()->with('error', 'Gagal menghapus data barang.');
    }
}