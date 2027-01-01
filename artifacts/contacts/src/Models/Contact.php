<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Eloquent model representing a Contact entity.
 */
class Contact extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'entity_id',
        'contact_type_id',
        'contact_value',
        'is_primary',
        'is_verified',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'entity_id' => 'integer',
        'contact_type_id' => 'integer',
        'is_primary' => 'boolean',
        'is_verified' => 'boolean',
    ];

    /**
     * The entity the contact belongs to.
     *
     * @return BelongsTo<Entity, $this>
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * The taxonomy type defining this contact's contact type.
     *
     * @return BelongsTo<Type, $this>
     */
    public function contactType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'contact_type_id')
            ->where('model', 'contact');
    }
}
