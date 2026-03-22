<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TenantApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Middleware\EnsureTenantExists;
use App\Http\Middleware\TenantAuthentication;

Route::middleware(['api'])->group(function () {
    Route::prefix('{subdomain}')->group(function () {
        Route::get('/', [TenantApiController::class, 'index']);
        Route::get('/settings', [TenantApiController::class, 'settings']);
        Route::get('/hero', [TenantApiController::class, 'hero']);
        Route::get('/vision-mission', [TenantApiController::class, 'visionMission']);
        Route::get('/organization', [TenantApiController::class, 'organization']);
        Route::get('/programs', [TenantApiController::class, 'programs']);
        Route::get('/gallery', [TenantApiController::class, 'gallery']);
        Route::get('/globe-locations', [TenantApiController::class, 'globeLocations']);
        Route::get('/faqs', [TenantApiController::class, 'faqs']);
        Route::post('/ai/chat', [AdminController::class, 'aiChat']);
    });
});

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth:sanctum', TenantAuthentication::class])->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    Route::prefix('admin')->middleware([EnsureTenantExists::class])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);

        Route::get('/hero', [AdminController::class, 'getHeroes']);
        Route::post('/hero', [AdminController::class, 'createHero']);
        Route::put('/hero/{id}', [AdminController::class, 'updateHero']);
        Route::delete('/hero/{id}', [AdminController::class, 'deleteHero']);

        Route::get('/vision-mission', [AdminController::class, 'getVisionMissions']);
        Route::post('/vision-mission', [AdminController::class, 'createVisionMission']);
        Route::put('/vision-mission/{id}', [AdminController::class, 'updateVisionMission']);
        Route::delete('/vision-mission/{id}', [AdminController::class, 'deleteVisionMission']);

        Route::get('/organization', [AdminController::class, 'getOrganizationMembers']);
        Route::post('/organization', [AdminController::class, 'createMember']);
        Route::put('/organization/{id}', [AdminController::class, 'updateMember']);
        Route::delete('/organization/{id}', [AdminController::class, 'deleteMember']);

        Route::get('/programs', [AdminController::class, 'getPrograms']);
        Route::post('/programs', [AdminController::class, 'createProgram']);
        Route::put('/programs/{id}', [AdminController::class, 'updateProgram']);
        Route::delete('/programs/{id}', [AdminController::class, 'deleteProgram']);

        Route::get('/gallery', [AdminController::class, 'getGallery']);
        Route::post('/gallery', [AdminController::class, 'createGalleryItem']);
        Route::put('/gallery/{id}', [AdminController::class, 'updateGalleryItem']);
        Route::delete('/gallery/{id}', [AdminController::class, 'deleteGalleryItem']);

        Route::get('/globe-locations', [AdminController::class, 'getGlobeLocations']);
        Route::post('/globe-locations', [AdminController::class, 'createGlobeLocation']);
        Route::put('/globe-locations/{id}', [AdminController::class, 'updateGlobeLocation']);
        Route::delete('/globe-locations/{id}', [AdminController::class, 'deleteGlobeLocation']);

        Route::get('/faqs', [AdminController::class, 'getFaqs']);
        Route::post('/faqs', [AdminController::class, 'createFaq']);
        Route::put('/faqs/{id}', [AdminController::class, 'updateFaq']);
        Route::delete('/faqs/{id}', [AdminController::class, 'deleteFaq']);

        Route::get('/settings', [AdminController::class, 'getSettings']);
        Route::put('/settings', [AdminController::class, 'updateSettings']);
        Route::post('/settings/theme', [AdminController::class, 'updateTheme']);
    });
});
