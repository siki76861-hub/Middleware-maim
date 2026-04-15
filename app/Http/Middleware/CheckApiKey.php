<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');

        if ($apiKey !== 'secret123') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: invalid or missing API key.',
            ], 401);
        }

        return $next($request);
    }
}
