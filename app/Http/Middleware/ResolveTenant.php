<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $apiKey = $request->header('X-API-Key');

        if (!$apiKey) {
            return response()->json(['message' => 'API key missing'], 401);
        }
        $tenant = Tenant::query()->where('api_key', $apiKey)->first();

        if (!$tenant) {
            return response()->json(['message' => 'Invalid API key'], 401);
        }
        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
