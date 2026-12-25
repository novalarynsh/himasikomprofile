<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $configuredKey = config('himasikom.portal.api_key');
        $providedKey = $request->header('X-API-Key') ?: $request->bearerToken();

        if (
            !is_string($configuredKey)
            || trim($configuredKey) === ''
            || !is_string($providedKey)
            || !hash_equals($configuredKey, $providedKey)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid or missing API key.',
            ], 401);
        }

        return $next($request);
    }
}
