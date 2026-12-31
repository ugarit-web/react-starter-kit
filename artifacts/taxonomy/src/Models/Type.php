<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Type entity, with translatable attributes (stored in its
 * translation table) and soft deletion.
 */
class Type extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'model',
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
        'description',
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
     * Fallback mapping for translatable fields.
     *
     * @var array<string, string>
     */
    protected array $translatableFallback = [
        'name' => 'slug',
        'description' => 'slug',
    ];

    /**
     * Scope query to types designated for a specific target model.
     *
     * @param  \Heritage\Database\Eloquent\Builder  $query
     * @param  string  $model
     * @return \Heritage\Database\Eloquent\Builder
     */
    public function scopeForModel($query, string $model)
    {
        return $query->where('model', $model);
    }
}
