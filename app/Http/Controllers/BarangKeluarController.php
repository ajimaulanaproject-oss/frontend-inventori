<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangResponse = Http::get('http://localhost:8000/api/barang');
        $barang = $barangResponse->json()['data'] ?? [];

        return view('transaksi.keluar', compact('barang'));
    }

    public function store(Request $request)
    {
        $response = Http::post('http://localhost:8000/api/barang-keluar', [
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'tujuan' => $request->tujuan, // Tambahan field tujuan
            'keterangan' => $request->keterangan,
        ]);

        if ($response->successful()) {
            return redirect('/barang')->with('success', 'Barang Keluar berhasil dicatat, Stok berkurang!');
        } else {
            // Menangkap pesan error cerdas dari Lumen (misal: stok kurang)
            $pesanError = $response->json()['message'] ?? 'Gagal mencatat Barang Keluar.';
            return back()->with('error', $pesanError);
        }
    }
}