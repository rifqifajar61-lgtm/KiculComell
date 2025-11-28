<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        // Cek apakah user sudah login dan punya role admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Forbidden: Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
