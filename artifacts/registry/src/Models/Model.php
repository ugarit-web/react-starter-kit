<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model as BaseModel;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Model entity, with translatable attributes (stored in its
 * translation table) and soft deletion.
 */
class Model extends BaseModel
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'artifact_id',
        'name',
        'class_path',
        'is_active',
    ];

    /**
     * Translatable attribute keys handled by the translation layer.
     *
     * @var list<string>
     */
    protected array $translatable = [
        'display_name',
        'description',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'artifact_id' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Fallback mapping for translatable fields.
     *
     * @var array<string, string>
     */
    protected array $translatableFallback = [
    ];

    /**
     * The artifact the model belongs to.
     *
     * @return BelongsTo<Artifact, $this>
     */
    public function artifact(): BelongsTo
    {
        return $this->belongsTo(Artifact::class);
    }
}
