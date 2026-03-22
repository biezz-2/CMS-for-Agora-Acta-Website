<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\HeroSection;
use App\Models\VisionMission;
use App\Models\OrganizationMember;
use App\Models\Program;
use App\Models\GalleryItem;
use App\Models\GlobeLocation;
use App\Models\Faq;
use Illuminate\Support\Collection;

/**
 * ContentService - Handles all content-related business logic
 *
 * Centralizes CRUD operations for all content types per tenant
 */
class ContentService
{
    /**
     * Get hero sections for tenant
     */
    public function getHeroSections(Tenant $tenant): Collection
    {
        return $tenant->heroSection()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
    }

    /**
     * Get active hero section
     */
    public function getActiveHero(Tenant $tenant): ?HeroSection
    {
        return $tenant->heroSection()
            ->where('is_active', true)
            ->first();
    }

    /**
     * Create hero section
     */
    public function createHero(Tenant $tenant, array $data): HeroSection
    {
        return $tenant->heroSection()->create($data);
    }

    /**
     * Update hero section
     */
    public function updateHero(HeroSection $hero, array $data): HeroSection
    {
        $hero->update($data);
        return $hero->fresh();
    }

    /**
     * Delete hero section
     */
    public function deleteHero(HeroSection $hero): void
    {
        $hero->delete();
    }

    /**
     * Get vision statements
     */
    public function getVisions(Tenant $tenant): Collection
    {
        return $tenant->visionMissions()
            ->vision()
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get mission statements
     */
    public function getMissions(Tenant $tenant): Collection
    {
        return $tenant->visionMissions()
            ->mission()
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Create vision/mission
     */
    public function createVisionMission(Tenant $tenant, array $data): VisionMission
    {
        return $tenant->visionMissions()->create($data);
    }

    /**
     * Update vision/mission
     */
    public function updateVisionMission(VisionMission $vm, array $data): VisionMission
    {
        $vm->update($data);
        return $vm->fresh();
    }

    /**
     * Delete vision/mission
     */
    public function deleteVisionMission(VisionMission $vm): void
    {
        $vm->delete();
    }

    /**
     * Get organization members
     */
    public function getOrganizationMembers(Tenant $tenant): Collection
    {
        return $tenant->organizationMembers()
            ->leadersFirst()
            ->get();
    }

    /**
     * Create organization member
     */
    public function createMember(Tenant $tenant, array $data): OrganizationMember
    {
        // Handle photo upload if present
        if (isset($data['photo'])) {
            $data['photo_path'] = $data['photo']->store('members/photos', 'public');
            unset($data['photo']);
        }

        return $tenant->organizationMembers()->create($data);
    }

    /**
     * Update organization member
     */
    public function updateMember(OrganizationMember $member, array $data): OrganizationMember
    {
        // Handle photo upload if present
        if (isset($data['photo'])) {
            $data['photo_path'] = $data['photo']->store('members/photos', 'public');
            unset($data['photo']);
        }

        $member->update($data);
        return $member->fresh();
    }

    /**
     * Delete organization member
     */
    public function deleteMember(OrganizationMember $member): void
    {
        $member->delete();
    }

    /**
     * Reorder organization members
     */
    public function reorderMembers(array $order): void
    {
        foreach ($order as $index => $id) {
            OrganizationMember::where('id', $id)->update(['sort_order' => $index]);
        }
    }

    /**
     * Get active programs
     */
    public function getPrograms(Tenant $tenant): Collection
    {
        return $tenant->programs()
            ->active()
            ->ordered()
            ->get();
    }

    /**
     * Create program
     */
    public function createProgram(Tenant $tenant, array $data): Program
    {
        if (isset($data['image'])) {
            $data['image_path'] = $data['image']->store('programs/images', 'public');
            unset($data['image']);
        }

        return $tenant->programs()->create($data);
    }

    /**
     * Update program
     */
    public function updateProgram(Program $program, array $data): Program
    {
        if (isset($data['image'])) {
            $data['image_path'] = $data['image']->store('programs/images', 'public');
            unset($data['image']);
        }

        $program->update($data);
        return $program->fresh();
    }

    /**
     * Delete program
     */
    public function deleteProgram(Program $program): void
    {
        $program->delete();
    }

    /**
     * Get gallery items
     */
    public function getGalleryItems(Tenant $tenant): Collection
    {
        return $tenant->galleryItems()
            ->ordered()
            ->get();
    }

    /**
     * Create gallery item
     */
    public function createGalleryItem(Tenant $tenant, array $data): GalleryItem
    {
        if (isset($data['file'])) {
            $data['file_path'] = $data['file']->store('gallery', 'public');
            unset($data['file']);
        }

        return $tenant->galleryItems()->create($data);
    }

    /**
     * Update gallery item
     */
    public function updateGalleryItem(GalleryItem $item, array $data): GalleryItem
    {
        if (isset($data['file'])) {
            $data['file_path'] = $data['file']->store('gallery', 'public');
            unset($data['file']);
        }

        $item->update($data);
        return $item->fresh();
    }

    /**
     * Delete gallery item
     */
    public function deleteGalleryItem(GalleryItem $item): void
    {
        $item->delete();
    }

    /**
     * Get active globe locations
     */
    public function getGlobeLocations(Tenant $tenant): Collection
    {
        return $tenant->globeLocations()
            ->active()
            ->get();
    }

    /**
     * Create globe location
     */
    public function createGlobeLocation(Tenant $tenant, array $data): GlobeLocation
    {
        return $tenant->globeLocations()->create($data);
    }

    /**
     * Update globe location
     */
    public function updateGlobeLocation(GlobeLocation $location, array $data): GlobeLocation
    {
        $location->update($data);
        return $location->fresh();
    }

    /**
     * Delete globe location
     */
    public function deleteGlobeLocation(GlobeLocation $location): void
    {
        $location->delete();
    }

    /**
     * Get active FAQs
     */
    public function getFaqs(Tenant $tenant): Collection
    {
        return $tenant->faqs()
            ->active()
            ->ordered()
            ->get();
    }

    /**
     * Create FAQ
     */
    public function createFaq(Tenant $tenant, array $data): Faq
    {
        return $tenant->faqs()->create($data);
    }

    /**
     * Update FAQ
     */
    public function updateFaq(Faq $faq, array $data): Faq
    {
        $faq->update($data);
        return $faq->fresh();
    }

    /**
     * Delete FAQ
     */
    public function deleteFaq(Faq $faq): void
    {
        $faq->delete();
    }

    /**
     * Get all content data for API response
     */
    public function getAllContent(Tenant $tenant): array
    {
        return [
            'settings' => $tenant->full_data,
            'hero' => $this->getActiveHero($tenant)?->toApiArray(),
            'vision_missions' => [
                'vision' => $this->getVisions($tenant)->map->toApiArray()->toArray(),
                'missions' => $this->getMissions($tenant)->map->toApiArray()->toArray(),
            ],
            'organization' => $this->getOrganizationMembers($tenant)->map->toApiArray()->toArray(),
            'programs' => $this->getPrograms($tenant)->map->toApiArray()->toArray(),
            'gallery' => $this->getGalleryItems($tenant)->map->toApiArray()->toArray(),
            'globe_locations' => $this->getGlobeLocations($tenant)->map->toApiArray()->toArray(),
            'faqs' => $this->getFaqs($tenant)->map->toApiArray()->toArray(),
        ];
    }
}
