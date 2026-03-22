<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * VisionMission Model - Vision and mission content
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $type
 * @property string $content
 * @property int $sort_order
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class VisionMission extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'type',
        'content',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Type constants
     */
    public const TYPE_VISION = 'vision';
    public const TYPE_MISSION = 'mission';

    /**
     * Get the tenant this vision/mission belongs to
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope to get only visions
     */
    public function scopeVision($query)
    {
        return $query->where('type', self::TYPE_VISION);
    }

    /**
     * Scope to get only missions
     */
    public function scopeMission($query)
    {
        return $query->where('type', self::TYPE_MISSION);
    }

    /**
     * Convert to API-friendly array
     */
    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'content' => $this->content,
            'sort_order' => $this->sort_order,
        ];
    }
}
