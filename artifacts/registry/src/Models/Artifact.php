<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model as BaseModel;
use Heritage\Database\Eloquent\Relations\HasMany;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Artifact entity, with translatable attributes (stored in its
 * translation table) and soft deletion.
 */
class Artifact extends BaseModel
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'artifact_type',
        'version',
        'is_enabled',
    ];

    /**
     * Translatable attribute keys handled by the translation layer.
     *
     * @var list<string>
     */
    protected array $translatable = [
        'name',
        'description',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    /**
     * Fallback mapping for translatable fields.
     *
     * @var array<string, string>
     */
    protected array $translatableFallback = [
        'name' => 'slug',
        'description' => 'slug',
    ];

    /**
     * The models of the artifact.
     *
     * @return HasMany<Model, $this>
     */
    public function models(): HasMany
    {
        return $this->hasMany(Model::class);
    }
}
