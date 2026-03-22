<?php

namespace App\Http\Middleware;

use App\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * MultiTenantMiddleware - Identifies and sets tenant context from subdomain
 *
 * This middleware extracts the subdomain from incoming requests and
 * resolves the corresponding tenant. It sets the tenant in the
 * request attributes for use by controllers and services.
 */
class MultiTenantMiddleware
{
    /**
     * @var TenantService
     */
    protected TenantService $tenantService;

    /**
     * Create a new middleware instance.
     */
    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Extract subdomain from request
        $subdomain = $this->extractSubdomain($request);

        // Store subdomain in request for later use
        $request->attributes->set('subdomain', $subdomain);

        // If no subdomain, skip tenant resolution
        if (!$subdomain) {
            return $next($request);
        }

        // Resolve tenant by subdomain
        $tenant = $this->tenantService->getBySubdomain($subdomain);

        if ($tenant) {
            // Set tenant in request for dependency injection
            $request->attributes->set('tenant', $tenant);
            $request->attributes->set('tenant_id', $tenant->id);
        } else {
            // Tenant not found - could return 404 for public routes
            $request->attributes->set('tenant', null);
            $request->attributes->set('tenant_id', null);
        }

        return $next($request);
    }

    /**
     * Extract subdomain from the request.
     */
    protected function extractSubdomain(Request $request): ?string
    {
        // Get the host from the request
        $host = $request->getHost();

        // Parse host to extract subdomain
        // Expected format: subdomain.domain.tld or subdomain.domain.com
        $parts = explode('.', $host);

        // If we have more than 2 parts, first part is subdomain
        if (count($parts) >= 3) {
            return $parts[0];
        }

        // Check for localhost with subdomain prefix
        // e.g., localhost:8000 -> no subdomain
        // e.g., mysite.localhost:8000 -> subdomain is 'mysite'
        if (count($parts) === 2 && str_contains($parts[0], '-')) {
            // Could be subdomain.domain format
            return $parts[0];
        }

        // For local development with subdomain in header
        $subdomainHeader = $request->header('X-Tenant-Subdomain');
        if ($subdomainHeader) {
            return $subdomainHeader;
        }

        return null;
    }
}
