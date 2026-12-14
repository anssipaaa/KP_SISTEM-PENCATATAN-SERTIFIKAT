<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Cek apakah user sudah login
        if (! Auth::check()) {
            return redirect('login');
        }

        // 2. Cek apakah role user SESUAI dengan salah satu role yang diizinkan
        // Contoh penggunaan: middleware('role:admin,super_admin')
        if (! in_array(Auth::user()->role, $roles)) {
            return redirect('/dashboard');
        }

        // 3. Jika aman, persilakan masuk
        return $next($request);
    }
}
