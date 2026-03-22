<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * GlobeLocation Model - 3D Globe markers
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 * @property float $latitude
 * @property float $longitude
 * @property string|null $description
 * @property bool $is_active
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class GlobeLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'latitude',
        'longitude',
        'description',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_active' => 'boolean',
    ];

    /**
     * Get the tenant this location belongs to
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope to get only active locations
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Convert to API-friendly array
     */
    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'lat' => (float) $this->latitude,
            'lng' => (float) $this->longitude,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ];
    }
}
