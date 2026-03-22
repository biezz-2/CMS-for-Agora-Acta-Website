<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TenantService;
use App\Services\ContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TenantApiController extends Controller
{
    protected TenantService $tenantService;
    protected ContentService $contentService;

    public function __construct(TenantService $tenantService, ContentService $contentService)
    {
        $this->tenantService = $tenantService;
        $this->contentService = $contentService;
    }

    public function index(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json([
                'success' => false,
                'error' => 'Organization not found'
            ], 404);
        }

        $data = [
            'settings' => $this->tenantService->getPublicSettings($tenant),
            'hero' => $tenant->heroSection()->where('is_active', true)->first(),
            'vision_missions' => $this->contentService->getVisionMissionStructure($tenant),
            'organization' => $tenant->organizationMembers()->orderBy('sort_order')->get(),
            'programs' => $tenant->programs()->where('is_active', true)->orderBy('sort_order')->get(),
            'gallery' => $tenant->galleryItems()->orderBy('sort_order')->get(),
            'globe_locations' => $tenant->globeLocations()->where('is_active', true)->get(),
            'faqs' => $tenant->faqs()->where('is_active', true)->orderBy('sort_order')->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function settings(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'error' => 'Not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->tenantService->getPublicSettings($tenant)
        ]);
    }

    public function hero(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'error' => 'Not found'], 404);
        }

        $hero = $tenant->heroSection()->where('is_active', true)->first();

        return response()->json([
            'success' => true,
            'data' => $hero
        ]);
    }

    public function visionMission(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'error' => 'Not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->contentService->getVisionMissionStructure($tenant)
        ]);
    }

    public function organization(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'error' => 'Not found'], 404);
        }

        $members = $tenant->organizationMembers()->orderBy('sort_order')->get();

        return response()->json([
            'success' => true,
            'data' => $members
        ]);
    }

    public function programs(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'error' => 'Not found'], 404);
        }

        $programs = $tenant->programs()->where('is_active', true)->orderBy('sort_order')->get();

        return response()->json([
            'success' => true,
            'data' => $programs
        ]);
    }

    public function gallery(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'error' => 'Not found'], 404);
        }

        $gallery = $tenant->galleryItems()->orderBy('sort_order')->get();

        return response()->json([
            'success' => true,
            'data' => $gallery
        ]);
    }

    public function globeLocations(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'error' => 'Not found'], 404);
        }

        $locations = $tenant->globeLocations()->where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => $locations
        ]);
    }

    public function faqs(Request $request, string $subdomain): JsonResponse
    {
        $tenant = \App\Models\Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'error' => 'Not found'], 404);
        }

        $faqs = $tenant->faqs()->where('is_active', true)->orderBy('sort_order')->get();

        return response()->json([
            'success' => true,
            'data' => $faqs
        ]);
    }
}
