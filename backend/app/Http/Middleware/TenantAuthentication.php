<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * TenantAuthentication - Ensures user belongs to the current tenant
 *
 * Use this middleware for admin routes that require user authentication
 * within a specific tenant context.
 */
class TenantAuthentication
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'Unauthenticated.',
            ], 401);
        }

        // Check if user's tenant matches the request subdomain
        $tenant = $request->attributes->get('tenant');

        if ($tenant && $user->tenant_id !== $tenant->id) {
            return response()->json([
                'success' => false,
                'error' => 'Access denied. You do not belong to this organization.',
            ], 403);
        }

        return $next($request);
    }
}
