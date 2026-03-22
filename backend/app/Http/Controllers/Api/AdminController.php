<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ContentService;
use App\Services\TenantService;
use App\Services\GeminiService;
use App\Models\HeroSection;
use App\Models\VisionMission;
use App\Models\OrganizationMember;
use App\Models\Program;
use App\Models\GalleryItem;
use App\Models\GlobeLocation;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * AdminController - Handles CMS admin operations
 *
 * All endpoints require authentication via Sanctum token.
 * User must belong to the tenant being managed.
 */
class AdminController extends Controller
{
    /**
     * @var ContentService
     */
    protected ContentService $contentService;

    /**
     * @var TenantService
     */
    protected TenantService $tenantService;

    /**
     * @var GeminiService
     */
    protected GeminiService $geminiService;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        ContentService $contentService,
        TenantService $tenantService,
        GeminiService $geminiService
    ) {
        $this->contentService = $contentService;
        $this->tenantService = $tenantService;
        $this->geminiService = $geminiService;
    }

    /**
     * Get dashboard statistics
     *
     * GET /api/admin/dashboard
     */
    public function dashboard(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $stats = $this->tenantService->getStats($tenant);

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    // ==================== Hero Section CRUD ====================

    /**
     * Get hero sections
     *
     * GET /api/admin/hero
     */
    public function getHeroes(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $heroes = $tenant->heroSection()->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data' => $heroes->map->toApiArray()->toArray(),
        ]);
    }

    /**
     * Create hero section
     *
     * POST /api/admin/hero
     */
    public function createHero(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'cta_text' => 'required|string|max:100',
            'cta_link' => 'required|string|max:255',
            'background_type' => 'in:image,video',
            'background_path' => 'nullable|string',
            'video_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $hero = $this->contentService->createHero($tenant, $request->all());

        return response()->json([
            'success' => true,
            'data' => $hero->toApiArray(),
        ], 201);
    }

    /**
     * Update hero section
     *
     * PUT /api/admin/hero/{id}
     */
    public function updateHero(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $hero = HeroSection::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$hero) {
            return response()->json([
                'success' => false,
                'error' => 'Hero section not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'subtitle' => 'nullable|string',
            'cta_text' => 'string|max:100',
            'cta_link' => 'string|max:255',
            'background_type' => 'in:image,video',
            'background_path' => 'nullable|string',
            'video_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $hero = $this->contentService->updateHero($hero, $request->all());

        return response()->json([
            'success' => true,
            'data' => $hero->toApiArray(),
        ]);
    }

    /**
     * Delete hero section
     *
     * DELETE /api/admin/hero/{id}
     */
    public function deleteHero(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $hero = HeroSection::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$hero) {
            return response()->json([
                'success' => false,
                'error' => 'Hero section not found.',
            ], 404);
        }

        $this->contentService->deleteHero($hero);

        return response()->json([
            'success' => true,
            'message' => 'Hero section deleted.',
        ]);
    }

    // ==================== Vision/Mission CRUD ====================

    /**
     * Get vision/mission
     *
     * GET /api/admin/vision-mission
     */
    public function getVisionMissions(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $items = $tenant->visionMissions()->orderBy('type')->orderBy('sort_order')->get();

        return response()->json([
            'success' => true,
            'data' => $items->map->toApiArray()->toArray(),
        ]);
    }

    /**
     * Create vision/mission
     *
     * POST /api/admin/vision-mission
     */
    public function createVisionMission(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'type' => 'required|in:vision,mission',
            'content' => 'required|string',
            'sort_order' => 'integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $item = $this->contentService->createVisionMission($tenant, $request->all());

        return response()->json([
            'success' => true,
            'data' => $item->toApiArray(),
        ], 201);
    }

    /**
     * Update vision/mission
     *
     * PUT /api/admin/vision-mission/{id}
     */
    public function updateVisionMission(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $item = VisionMission::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$item) {
            return response()->json([
                'success' => false,
                'error' => 'Item not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'in:vision,mission',
            'content' => 'string',
            'sort_order' => 'integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $item = $this->contentService->updateVisionMission($item, $request->all());

        return response()->json([
            'success' => true,
            'data' => $item->toApiArray(),
        ]);
    }

    /**
     * Delete vision/mission
     *
     * DELETE /api/admin/vision-mission/{id}
     */
    public function deleteVisionMission(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $item = VisionMission::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$item) {
            return response()->json([
                'success' => false,
                'error' => 'Item not found.',
            ], 404);
        }

        $this->contentService->deleteVisionMission($item);

        return response()->json([
            'success' => true,
            'message' => 'Item deleted.',
        ]);
    }

    // ==================== Organization Member CRUD ====================

    /**
     * Get organization members
     *
     * GET /api/admin/organization
     */
    public function getOrganizationMembers(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $members = $this->contentService->getOrganizationMembers($tenant);

        return response()->json([
            'success' => true,
            'data' => $members->map->toApiArray()->toArray(),
        ]);
    }

    /**
     * Create organization member
     *
     * POST /api/admin/organization
     */
    public function createMember(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:100',
            'photo' => 'nullable|image|max:2048',
            'quote' => 'nullable|string',
            'description' => 'nullable|string',
            'sort_order' => 'integer',
            'is_leader' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $member = $this->contentService->createMember($tenant, $request->all());

        return response()->json([
            'success' => true,
            'data' => $member->toApiArray(),
        ], 201);
    }

    /**
     * Update organization member
     *
     * PUT /api/admin/organization/{id}
     */
    public function updateMember(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $member = OrganizationMember::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$member) {
            return response()->json([
                'success' => false,
                'error' => 'Member not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'position' => 'string|max:100',
            'photo' => 'nullable|image|max:2048',
            'quote' => 'nullable|string',
            'description' => 'nullable|string',
            'sort_order' => 'integer',
            'is_leader' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $member = $this->contentService->updateMember($member, $request->all());

        return response()->json([
            'success' => true,
            'data' => $member->toApiArray(),
        ]);
    }

    /**
     * Delete organization member
     *
     * DELETE /api/admin/organization/{id}
     */
    public function deleteMember(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $member = OrganizationMember::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$member) {
            return response()->json([
                'success' => false,
                'error' => 'Member not found.',
            ], 404);
        }

        $this->contentService->deleteMember($member);

        return response()->json([
            'success' => true,
            'message' => 'Member deleted.',
        ]);
    }

    // ==================== Program CRUD ====================

    /**
     * Get programs
     *
     * GET /api/admin/programs
     */
    public function getPrograms(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $programs = $tenant->programs()->ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $programs->map->toApiArray()->toArray(),
        ]);
    }

    /**
     * Create program
     *
     * POST /api/admin/programs
     */
    public function createProgram(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:2048',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $program = $this->contentService->createProgram($tenant, $request->all());

        return response()->json([
            'success' => true,
            'data' => $program->toApiArray(),
        ], 201);
    }

    /**
     * Update program
     *
     * PUT /api/admin/programs/{id}
     */
    public function updateProgram(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $program = Program::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$program) {
            return response()->json([
                'success' => false,
                'error' => 'Program not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:2048',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $program = $this->contentService->updateProgram($program, $request->all());

        return response()->json([
            'success' => true,
            'data' => $program->toApiArray(),
        ]);
    }

    /**
     * Delete program
     *
     * DELETE /api/admin/programs/{id}
     */
    public function deleteProgram(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $program = Program::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$program) {
            return response()->json([
                'success' => false,
                'error' => 'Program not found.',
            ], 404);
        }

        $this->contentService->deleteProgram($program);

        return response()->json([
            'success' => true,
            'message' => 'Program deleted.',
        ]);
    }

    // ==================== Gallery CRUD ====================

    /**
     * Get gallery items
     *
     * GET /api/admin/gallery
     */
    public function getGallery(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $items = $this->contentService->getGalleryItems($tenant);

        return response()->json([
            'success' => true,
            'data' => $items->map->toApiArray()->toArray(),
        ]);
    }

    /**
     * Create gallery item
     *
     * POST /api/admin/gallery
     */
    public function createGalleryItem(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'type' => 'required|in:image,video',
            'title' => 'required|string|max:255',
            'file' => 'nullable|file|max:10240',
            'video_url' => 'nullable|url',
            'caption' => 'nullable|string',
            'sort_order' => 'integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $item = $this->contentService->createGalleryItem($tenant, $request->all());

        return response()->json([
            'success' => true,
            'data' => $item->toApiArray(),
        ], 201);
    }

    /**
     * Update gallery item
     *
     * PUT /api/admin/gallery/{id}
     */
    public function updateGalleryItem(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $item = GalleryItem::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$item) {
            return response()->json([
                'success' => false,
                'error' => 'Item not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'in:image,video',
            'title' => 'string|max:255',
            'file' => 'nullable|file|max:10240',
            'video_url' => 'nullable|url',
            'caption' => 'nullable|string',
            'sort_order' => 'integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $item = $this->contentService->updateGalleryItem($item, $request->all());

        return response()->json([
            'success' => true,
            'data' => $item->toApiArray(),
        ]);
    }

    /**
     * Delete gallery item
     *
     * DELETE /api/admin/gallery/{id}
     */
    public function deleteGalleryItem(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $item = GalleryItem::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$item) {
            return response()->json([
                'success' => false,
                'error' => 'Item not found.',
            ], 404);
        }

        $this->contentService->deleteGalleryItem($item);

        return response()->json([
            'success' => true,
            'message' => 'Item deleted.',
        ]);
    }

    // ==================== Globe Location CRUD ====================

    /**
     * Get globe locations
     *
     * GET /api/admin/globe-locations
     */
    public function getGlobeLocations(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $locations = $tenant->globeLocations()->get();

        return response()->json([
            'success' => true,
            'data' => $locations->map->toApiArray()->toArray(),
        ]);
    }

    /**
     * Create globe location
     *
     * POST /api/admin/globe-locations
     */
    public function createGlobeLocation(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $location = $this->contentService->createGlobeLocation($tenant, $request->all());

        return response()->json([
            'success' => true,
            'data' => $location->toApiArray(),
        ], 201);
    }

    /**
     * Update globe location
     *
     * PUT /api/admin/globe-locations/{id}
     */
    public function updateGlobeLocation(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $location = GlobeLocation::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$location) {
            return response()->json([
                'success' => false,
                'error' => 'Location not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'latitude' => 'numeric|between:-90,90',
            'longitude' => 'numeric|between:-180,180',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $location = $this->contentService->updateGlobeLocation($location, $request->all());

        return response()->json([
            'success' => true,
            'data' => $location->toApiArray(),
        ]);
    }

    /**
     * Delete globe location
     *
     * DELETE /api/admin/globe-locations/{id}
     */
    public function deleteGlobeLocation(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $location = GlobeLocation::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$location) {
            return response()->json([
                'success' => false,
                'error' => 'Location not found.',
            ], 404);
        }

        $this->contentService->deleteGlobeLocation($location);

        return response()->json([
            'success' => true,
            'message' => 'Location deleted.',
        ]);
    }

    // ==================== FAQ CRUD ====================

    /**
     * Get FAQs
     *
     * GET /api/admin/faqs
     */
    public function getFaqs(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $faqs = $tenant->faqs()->ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $faqs->map->toApiArray()->toArray(),
        ]);
    }

    /**
     * Create FAQ
     *
     * POST /api/admin/faqs
     */
    public function createFaq(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $faq = $this->contentService->createFaq($tenant, $request->all());

        return response()->json([
            'success' => true,
            'data' => $faq->toApiArray(),
        ], 201);
    }

    /**
     * Update FAQ
     *
     * PUT /api/admin/faqs/{id}
     */
    public function updateFaq(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $faq = Faq::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$faq) {
            return response()->json([
                'success' => false,
                'error' => 'FAQ not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'question' => 'string|max:255',
            'answer' => 'string',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $faq = $this->contentService->updateFaq($faq, $request->all());

        return response()->json([
            'success' => true,
            'data' => $faq->toApiArray(),
        ]);
    }

    /**
     * Delete FAQ
     *
     * DELETE /api/admin/faqs/{id}
     */
    public function deleteFaq(Request $request, int $id): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');
        $faq = Faq::where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$faq) {
            return response()->json([
                'success' => false,
                'error' => 'FAQ not found.',
            ], 404);
        }

        $this->contentService->deleteFaq($faq);

        return response()->json([
            'success' => true,
            'message' => 'FAQ deleted.',
        ]);
    }

    // ==================== Settings ====================

    /**
     * Get tenant settings
     *
     * GET /api/admin/settings
     */
    public function getSettings(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        return response()->json([
            'success' => true,
            'data' => $tenant->full_data,
        ]);
    }

    /**
     * Update tenant settings
     *
     * PUT /api/admin/settings
     */
    public function updateSettings(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'logo' => 'nullable|image|max:2048',
            'favicon' => 'nullable|image|max:1024',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $updateData = [];

        if ($request->has('name')) {
            $updateData['name'] = $request->name;
        }

        if ($request->hasFile('logo')) {
            $tenant = $this->tenantService->updateLogo($tenant, $request->file('logo'));
        }

        if ($request->hasFile('favicon')) {
            $tenant = $this->tenantService->updateFavicon($tenant, $request->file('favicon'));
        }

        if (!empty($updateData)) {
            $tenant = $this->tenantService->update($tenant, $updateData);
        }

        return response()->json([
            'success' => true,
            'data' => $tenant->full_data,
        ]);
    }

    /**
     * Update theme
     *
     * PUT /api/admin/settings/theme
     */
    public function updateTheme(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'primary' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'accent' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $tenant = $this->tenantService->updateTheme($tenant, $request->all());

        return response()->json([
            'success' => true,
            'data' => [
                'primary' => $tenant->theme_primary,
                'accent' => $tenant->theme_accent,
            ],
        ]);
    }

    // ==================== AI Settings ====================

    /**
     * Get AI settings
     *
     * GET /api/admin/settings/ai
     */
    public function getAiSettings(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        return response()->json([
            'success' => true,
            'data' => [
                'ai_enabled' => $tenant->ai_enabled,
                'gemini_prompt' => $tenant->gemini_prompt,
                'has_api_key' => !empty($tenant->gemini_api_key),
            ],
        ]);
    }

    /**
     * Update AI settings
     *
     * PUT /api/admin/settings/ai
     */
    public function updateAiSettings(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'api_key' => 'nullable|string',
            'prompt' => 'nullable|string|max:2000',
            'enabled' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $tenant = $this->geminiService->configureAi($tenant, $request->only(['api_key', 'prompt', 'enabled']));

            return response()->json([
                'success' => true,
                'data' => [
                    'ai_enabled' => $tenant->ai_enabled,
                    'gemini_prompt' => $tenant->gemini_prompt,
                    'has_api_key' => !empty($tenant->gemini_api_key),
                ],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * AI Chat endpoint
     *
     * POST /api/{subdomain}/ai/chat
     */
    public function aiChat(Request $request): JsonResponse
    {
        $tenant = $request->attributes->get('tenant');

        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
            'history' => 'nullable|array',
            'history.*.role' => 'required|in:user,model',
            'history.*.content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $result = $this->geminiService->chat($tenant, $request->message, $request->history ?? []);

        return response()->json($result);
    }
}
