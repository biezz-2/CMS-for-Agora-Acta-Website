<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * GalleryItem Model - Photo/Video gallery
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $type
 * @property string $title
 * @property string|null $file_path
 * @property string|null $video_url
 * @property string|null $caption
 * @property int $sort_order
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class GalleryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'type',
        'title',
        'file_path',
        'video_url',
        'caption',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Type constants
     */
    public const TYPE_IMAGE = 'image';
    public const TYPE_VIDEO = 'video';

    /**
     * Get the tenant this gallery item belongs to
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the full URL for file
     */
    public function getFileUrlAttribute(): ?string
    {
        if ($this->file_path) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }

    /**
     * Check if this is a video item
     */
    public function isVideo(): bool
    {
        return $this->type === self::TYPE_VIDEO;
    }

    /**
     * Get embed URL for video platforms
     */
    public function getEmbedUrlAttribute(): ?string
    {
        if ($this->video_url) {
            // YouTube
            if (preg_match('/youtube\.com\/watch\?v=([^&]+)/', $this->video_url, $matches)) {
                return 'https://www.youtube.com/embed/' . $matches[1];
            }
            // YouTube Shorts
            if (preg_match('/youtube\.com\/shorts\/([^?]+)/', $this->video_url, $matches)) {
                return 'https://www.youtube.com/embed/' . $matches[1];
            }
            // Vimeo
            if (preg_match('/vimeo\.com\/(\d+)/', $this->video_url, $matches)) {
                return 'https://player.vimeo.com/video/' . $matches[1];
            }
            return $this->video_url;
        }
        return null;
    }

    /**
     * Scope to order by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Convert to API-friendly array
     */
    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'file_url' => $this->file_url,
            'video_url' => $this->video_url,
            'embed_url' => $this->embed_url,
            'caption' => $this->caption,
            'sort_order' => $this->sort_order,
        ];
    }
}
