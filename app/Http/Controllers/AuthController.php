<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    // Menampilkan form login
    public function index()
    {
        return view('auth.login');
    }

    // Proses mengirim email & password ke Lumen
    public function login(Request $request)
    {
        $response = Http::post('http://localhost:8000/api/login', [
            'email' => $request->email,
            'password' => $request->password
        ]);

        if ($response->successful()) {
            $data = $response->json()['data'];
            
            // Simpan Token dan Nama User ke dalam Session Laravel (sebagai "ID Card" sementara)
            session([
                'api_token' => $data['token'],
                'user_name' => $data['user']['name']
            ]);

            return redirect('/')->with('success', 'Berhasil Login! Selamat datang, ' . $data['user']['name']);
        }

        // Jika salah password / email
        return back()->with('error', 'Email atau Password salah!');
    }

    // Proses Logout (Menghapus tiket dari session)
    public function logout()
    {
        session()->flush(); // Hapus semua session
        return redirect('/login')->with('success', 'Berhasil Logout!');
    }
}