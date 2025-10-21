<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login
        if (!$request->user()) {
            return response()->json([
                'message' => 'Unauthorized - Login required.'
            ], 401);
        }

        // Cek role user
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Forbidden - Admin access only.'
            ], 403);
        }

        return $next($request);
    }
}
