<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DjMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect('/admin/login');
        }

        if (!in_array(auth()->user()->role, ['admin', 'dj'])) {
            abort(403, 'Akses hanya untuk admin dan DJ.');
        }

        return $next($request);
    }
}
