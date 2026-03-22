<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * OrganizationMember Model - Kabinat/Pengurus members
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 * @property string $position
 * @property string|null $photo_path
 * @property string|null $quote
 * @property string|null $description
 * @property int $sort_order
 * @property bool $is_leader
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class OrganizationMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'position',
        'photo_path',
        'quote',
        'description',
        'sort_order',
        'is_leader',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_leader' => 'boolean',
    ];

    /**
     * Get the tenant this member belongs to
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the full URL for photo
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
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
     * Scope to get leaders first
     */
    public function scopeLeadersFirst($query)
    {
        return $query->orderByDesc('is_leader')->orderBy('sort_order');
    }

    /**
     * Convert to API-friendly array
     */
    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position,
            'photo_url' => $this->photo_url,
            'quote' => $this->quote,
            'description' => $this->description,
            'sort_order' => $this->sort_order,
            'is_leader' => $this->is_leader,
        ];
    }
}
