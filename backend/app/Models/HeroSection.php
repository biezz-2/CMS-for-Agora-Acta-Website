<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * HeroSection Model - Hero content for tenant websites
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $title
 * @property string|null $subtitle
 * @property string $cta_text
 * @property string $cta_link
 * @property string $background_type
 * @property string|null $background_path
 * @property string|null $video_url
 * @property bool $is_active
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'title',
        'subtitle',
        'cta_text',
        'cta_link',
        'background_type',
        'background_path',
        'video_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Background type constants
     */
    public const TYPE_IMAGE = 'image';
    public const TYPE_VIDEO = 'video';

    /**
     * Get the tenant this hero belongs to
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the full URL for background media
     */
    public function getBackgroundUrlAttribute(): ?string
    {
        if ($this->background_path) {
            return asset('storage/' . $this->background_path);
        }
        return null;
    }

    /**
     * Convert to API-friendly array
     */
    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'cta_text' => $this->cta_text,
            'cta_link' => $this->cta_link,
            'background_type' => $this->background_type,
            'background_url' => $this->background_url,
            'video_url' => $this->video_url,
            'is_active' => $this->is_active,
        ];
    }
}
