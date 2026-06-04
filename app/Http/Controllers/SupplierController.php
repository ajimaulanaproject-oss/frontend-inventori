<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SupplierController extends Controller
{
    public function index()
    {
        // Mengambil daftar supplier dari Lumen
        $response = Http::get('http://127.0.0.1:8000/api/supplier');
        $supplier = $response->json()['data'] ?? [];

        return view('supplier.index', compact('supplier'));
    }

    public function store(Request $request)
    {
        $response = Http::post('http://127.0.0.1:8000/api/supplier', [
            'nama_supplier' => $request->nama_supplier,
            'kontak'        => $request->kontak,
            'alamat'        => $request->alamat
        ]);

        if ($response->successful()) {
            return back()->with('success', 'Data Supplier berhasil ditambahkan!');
        }
        return back()->with('error', 'Gagal menambahkan supplier.');
    }
}