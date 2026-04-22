<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekLogin
{
    public function handle(Request $request, Closure $next)
    {
        // Jika TIDAK ADA 'api_token' di session, tendang ke halaman login
        if (!session()->has('api_token')) {
            return redirect('/login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}