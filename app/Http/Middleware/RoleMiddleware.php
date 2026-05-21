<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle incoming request dan cek role user
     * 
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  Role yang diizinkan (bisa lebih dari 1)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Cek apakah user sudah login
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Anda harus login terlebih dahulu.');
        }

        $user = auth()->user();

        // Cek apakah role user ada di daftar role yang diizinkan
        if (!in_array($user->role, $roles)) {
            // Redirect berdasarkan role user
            return $this->redirectBasedOnRole($user->role);
        }

        return $next($request);
    }

    /**
     * Redirect user ke dashboard sesuai rolenya
     */
    private function redirectBasedOnRole(string $role): Response
    {
        $message = 'Anda tidak memiliki akses ke halaman tersebut.';

        return match($role) {
            'admin' => redirect()->route('superadmin.dashboard')->with('error', $message),
            'petugas' => redirect()->route('admin.dashboard')->with('error', $message),
            'user' => redirect()->route('user.dashboard')->with('error', $message),
            default => redirect()->route('login')->with('error', $message),
        };
    }
}