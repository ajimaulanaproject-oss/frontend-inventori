<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class KeuanganController extends Controller
{
    public function index()
    {
        // Mengambil data riwayat barang masuk dari Lumen
        $response = Http::get('http://127.0.0.1:8000/api/barang-masuk');
        $transaksi = $response->json()['data'] ?? [];

        // Kalkulasi total pengeluaran uang
        $total_pengeluaran = 0;
        foreach ($transaksi as $t) {
            $total_pengeluaran += $t['total_harga'] ?? 0;
        }

        return view('keuangan.index', compact('transaksi', 'total_pengeluaran'));
    }
}