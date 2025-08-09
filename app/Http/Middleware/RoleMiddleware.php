<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Http\Controllers\PenyelenggaraController;
use App\Http\Controllers\PesertaController;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) { // Harus login dulu
            return redirect('login');
        }

        $user = Auth::user();
        foreach ($roles as $role) {
            // if ($user->role == $role) { // Cek kolom 'role' di model Pengguna
            if ($user->role == $role) { // Cek kolom 'role' di model Pengguna
                return $next($request);
            }
        }

        // Jika peran tidak sesuai, bisa redirect ke halaman error atau dashboard peserta
        return redirect()->route('pengguna.dashboard')->with('error', 'Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}