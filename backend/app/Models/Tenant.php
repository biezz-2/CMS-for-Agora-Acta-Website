<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

/**
 * Tenant Model - Represents a tenant/organization in the multi-tenant system
 *
 * @property int $id
 * @property string $name
 * @property string $subdomain
 * @property string|null $logo_path
 * @property string|null $favicon_path
 * @property string $theme_primary
 * @property string $theme_accent
 * @property bool $is_active
 * @property string|null $gemini_api_key
 * @property string|null $gemini_prompt
 * @property bool $ai_enabled
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subdomain',
        'logo_path',
        'favicon_path',
        'theme_primary',
        'theme_accent',
        'is_active',
        'gemini_api_key',
        'gemini_prompt',
        'ai_enabled',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'ai_enabled' => 'boolean',
    ];

    protected $hidden = [
        'gemini_api_key',
    ];

    /**
     * Get decrypted Gemini API key
     */
    public function getGeminiApiKeyDecryptedAttribute(): ?string
    {
        if ($this->gemini_api_key) {
            return Crypt::decryptString($this->gemini_api_key);
        }
        return null;
    }

    /**
     * Set encrypted Gemini API key
     */
    public function setGeminiApiKeyAttribute(?string $value): void
    {
        $this->attributes['gemini_api_key'] = $value ? Crypt::encryptString($value) : null;
    }

    /**
     * Get all users belonging to this tenant
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get hero section content
     */
    public function heroSection(): HasMany
    {
        return $this->hasMany(HeroSection::class);
    }

    /**
     * Get vision and mission content
     */
    public function visionMissions(): HasMany
    {
        return $this->hasMany(VisionMission::class);
    }

    /**
     * Get organization members
     */
    public function organizationMembers(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }

    /**
     * Get work programs
     */
    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    /**
     * Get gallery items
     */
    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class);
    }

    /**
     * Get globe locations
     */
    public function globeLocations(): HasMany
    {
        return $this->hasMany(GlobeLocation::class);
    }

    /**
     * Get FAQs
     */
    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    /**
     * Get custom settings
     */
    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }

    /**
     * Get all tenant data as a single collection for API response
     */
    public function getFullDataAttribute(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'subdomain' => $this->subdomain,
            'logo_url' => $this->logo_path ? asset('storage/' . $this->logo_path) : null,
            'favicon_url' => $this->favicon_path ? asset('storage/' . $this->favicon_path) : null,
            'theme' => [
                'primary' => $this->theme_primary,
                'accent' => $this->theme_accent,
            ],
            'ai_enabled' => $this->ai_enabled,
            'gemini_prompt' => $this->gemini_prompt,
        ];
    }
}
