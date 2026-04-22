<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BarangMasukController extends Controller
{
    // 1. Menampilkan halaman & daftar barang masuk
    public function index()
    {
        // Ambil data barang untuk pilihan di dropdown form
        $barangResponse = Http::get('http://localhost:8000/api/barang');
        $barang = $barangResponse->json()['data'] ?? [];

        return view('transaksi.masuk', compact('barang'));
    }

    // 2. Fungsi untuk mengirim data ke API Lumen
    public function store(Request $request)
    {
        // Tembak data POST ke Backend
        $response = Http::post('http://localhost:8000/api/barang-masuk', [
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        if ($response->successful()) {
            // Redirect kembali ke halaman barang dengan pesan sukses
            return redirect('/barang')->with('success', 'Barang Masuk berhasil dicatat, Stok bertambah!');
        } else {
            return back()->with('error', 'Gagal mencatat Barang Masuk.');
        }
    }
}