<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureTenantExists - Ensures tenant exists for API routes
 *
 * Use this middleware for routes that require a valid tenant.
 * It will return 404 if tenant is not found.
 */
class EnsureTenantExists
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $request->attributes->get('tenant');

        if (!$tenant) {
            $subdomain = $request->attributes->get('subdomain');

            return response()->json([
                'success' => false,
                'error' => 'Organization not found.',
                'subdomain' => $subdomain,
            ], 404);
        }

        return $next($request);
    }
}
