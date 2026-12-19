<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses khusus admin.'], 403);
            }

            return redirect()->route('admin.login')->with('error', 'Silakan login sebagai admin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
