<?php

namespace Ugarit\Artifacts\Company\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\HasMany;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Branch entity.
 *
 * Includes:
 * - translation capabilities via Translatable
 * - soft deletion support
 * - a slug-based fallback for missing translations
 */
class Branch extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'active',
    ];

    /**
     * Translatable attribute keys handled by the translation layer.
     *
     * @var list<string>
     */
    protected array $translatable = [
        'name',
    ];

    /**
     * Attributes hidden from serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        //
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Relationships that should always be eager-loaded.
     *
     * @var array<int, string>
     */
    protected $with = [
        //
    ];

    /**
     * Fallback mapping for translatable fields.
     *
     * Used when a translation value is missing.
     * Example: ['name' => 'slug'] means "name" falls back to "slug".
     *
     * @var array<string, string>
     */
    protected array $translatableFallback = [
        'name' => 'slug',
    ];

    /**
     * The departments of the branch.
     *
     * @return HasMany<Department, $this>
     */
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }
}
