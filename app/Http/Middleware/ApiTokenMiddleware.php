<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('Authorization');

        // Ekstrak token setelah "Bearer "
        $providedToken = str_replace('Bearer ', '', $token);

        // Bandingkan dengan token di .env
        if ($providedToken !== env('API_TOKEN')) {
            return response()->json([
                'message' => 'Unauthorized: Invalid or missing API token'
            ], 401);
        }

        return $next($request);
    }
}