<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckKey
{
    public function handle(Request $request, Closure $next)
    {
    // Check both header and query parameter
        $key = $request->header('X-API-KEY') ?? $request->query('key');

        if ($key !== 'secret123') {
            return response()->json(['error' => 'Unauthorized Access'], 401);
        }

        return $next($request);
    }

}