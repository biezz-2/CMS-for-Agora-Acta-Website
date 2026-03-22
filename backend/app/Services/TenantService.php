<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * TenantService - Handles all tenant-related business logic
 *
 * This service implements the Repository Pattern to centralize
 * tenant data access and business logic.
 */
class TenantService
{
    /**
     * Cache TTL in seconds (1 hour)
     */
    protected const CACHE_TTL = 3600;

    /**
     * Get tenant by subdomain
     */
    public function getBySubdomain(string $subdomain): ?Tenant
    {
        // Use cache for better performance
        return Cache::remember("tenant:{$subdomain}", self::CACHE_TTL, function () use ($subdomain) {
            return Tenant::where('subdomain', $subdomain)
                ->where('is_active', true)
                ->first();
        });
    }

    /**
     * Get tenant by ID
     */
    public function getById(int $id): ?Tenant
    {
        return Cache::remember("tenant:id:{$id}", self::CACHE_TTL, function () use ($id) {
            return Tenant::find($id);
        });
    }

    /**
     * Create a new tenant with admin user
     */
    public function create(array $data): Tenant
    {
        $tenant = Tenant::create([
            'name' => $data['name'],
            'subdomain' => Str::slug($data['subdomain']),
            'theme_primary' => $data['theme_primary'] ?? '#000000',
            'theme_accent' => $data['theme_accent'] ?? '#FFD700',
        ]);

        // Clear cache
        $this->clearCache($tenant->subdomain);

        return $tenant;
    }

    /**
     * Update tenant settings
     */
    public function update(Tenant $tenant, array $data): Tenant
    {
        $tenant->update($data);
        $this->clearCache($tenant->subdomain);

        return $tenant->fresh();
    }

    /**
     * Update tenant theme
     */
    public function updateTheme(Tenant $tenant, array $theme): Tenant
    {
        $tenant->update([
            'theme_primary' => $theme['primary'] ?? $tenant->theme_primary,
            'theme_accent' => $theme['accent'] ?? $tenant->theme_accent,
        ]);

        $this->clearCache($tenant->subdomain);

        return $tenant->fresh();
    }

    /**
     * Upload and update logo
     */
    public function updateLogo(Tenant $tenant, $file): Tenant
    {
        $path = $file->store('logos', 'public');
        $tenant->update(['logo_path' => $path]);
        $this->clearCache($tenant->subdomain);

        return $tenant->fresh();
    }

    /**
     * Upload and update favicon
     */
    public function updateFavicon(Tenant $tenant, $file): Tenant
    {
        $path = $file->store('favicons', 'public');
        $tenant->update(['favicon_path' => $path]);
        $this->clearCache($tenant->subdomain);

        return $tenant->fresh();
    }

    /**
     * Check if subdomain is available
     */
    public function isSubdomainAvailable(string $subdomain): bool
    {
        $slug = Str::slug($subdomain);

        return !Tenant::where('subdomain', $slug)->exists();
    }

    /**
     * Activate tenant
     */
    public function activate(Tenant $tenant): Tenant
    {
        $tenant->update(['is_active' => true]);
        $this->clearCache($tenant->subdomain);

        return $tenant->fresh();
    }

    /**
     * Deactivate tenant
     */
    public function deactivate(Tenant $tenant): Tenant
    {
        $tenant->update(['is_active' => false]);
        $this->clearCache($tenant->subdomain);

        return $tenant->fresh();
    }

    /**
     * Get all active tenants (for super admin)
     */
    public function getAllActive(): \Illuminate\Database\Eloquent\Collection
    {
        return Tenant::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get tenant statistics
     */
    public function getStats(Tenant $tenant): array
    {
        return [
            'total_members' => $tenant->organizationMembers()->count(),
            'total_programs' => $tenant->programs()->count(),
            'total_gallery' => $tenant->galleryItems()->count(),
            'total_locations' => $tenant->globeLocations()->count(),
            'total_faqs' => $tenant->faqs()->count(),
        ];
    }

    /**
     * Clear tenant cache
     */
    public function clearCache(string $subdomain): void
    {
        Cache::forget("tenant:{$subdomain}");
    }

    /**
     * Clear all tenant caches
     */
    public function clearAllCache(): void
    {
        Cache::flush();
    }
}
