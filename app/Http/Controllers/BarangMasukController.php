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
        $barangResponse = Http::get('http://127.0.0.1:8000/api/barang');
        $barang = $barangResponse->json()['data'] ?? [];

        // Ambil data supplier dari API Lumen yang baru kita buat
        $supplierResponse = Http::get('http://127.0.0.1:8000/api/supplier');
        $supplier = $supplierResponse->json()['data'] ?? [];

        // Lempar data barang dan supplier ke tampilan HTML
        return view('transaksi.masuk', compact('barang', 'supplier'));
    }

    // 2. Fungsi untuk mengirim data ke API Lumen
    public function store(Request $request)
    {
        // Kalkulasi Keuangan Otomatis (Jumlah Barang x Harga Satuan)
        $total_harga = $request->jumlah * $request->harga_satuan;

        // Tembak data POST ke Backend
        $response = Http::post('http://127.0.0.1:8000/api/barang-masuk', [
            'barang_id'     => $request->barang_id,
            'supplier_id'   => $request->supplier_id,    // Tambahan Supplier
            'jumlah'        => $request->jumlah,
            'harga_satuan'  => $request->harga_satuan,   // Tambahan Harga Beli
            'total_harga'   => $total_harga,             // Hasil Kalkulasi
            'tanggal_masuk' => $request->tanggal_masuk,  // Disesuaikan dengan DB
            'keterangan'    => $request->keterangan,
        ]);

        if ($response->successful()) {
            // Redirect kembali ke halaman barang dengan pesan sukses
            return redirect('/barang')->with('success', 'Barang Masuk dari Supplier berhasil dicatat! Stok bertambah & Laporan Keuangan terupdate.');
        } else {
            return back()->with('error', 'Gagal mencatat Barang Masuk. Pastikan semua data terisi dengan benar.');
        }
    }
}