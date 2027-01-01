<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\Relations\HasMany;
use Heritage\Database\Eloquent\Relations\HasOne;
use Heritage\Database\Eloquent\SoftDeletes;
use Ugarit\Artifacts\Contacts\Models\Contact;
use Ugarit\Artifacts\Identity\Contracts\Models\EntityModelContract;
use Ugarit\Artifacts\Identity\Support\EntityModelResolver;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Eloquent model representing a unified Entity in the identity domain.
 */
class Entity extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'entity_type_id',
        'status',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'entity_type_id' => 'integer',
    ];

    /**
     * The taxonomy type defining this entity's entity type.
     *
     * @return BelongsTo<Type, $this>
     */
    public function entityType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'entity_type_id')
            ->where('model', 'entity');
    }

    /**
     * The user account branch of this entity, if it represents a human user.
     *
     * @return HasOne<User, $this>
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'entity_id', 'id');
    }

    /**
     * The store account branch of this entity, if it represents a store.
     *
     * @return HasOne<Store, $this>
     */
    public function store(): HasOne
    {
        return $this->hasOne(Store::class, 'entity_id', 'id');
    }

    /**
     * The contacts of the entity.
     *
     * @return HasMany<Contact, $this>
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    /**
     * The actors of the entity.
     *
     * @return HasMany<Actor, $this>
     */
    public function actors(): HasMany
    {
        return $this->hasMany(Actor::class);
    }

    /**
     * Resolve this entity into either its concrete single-file model override
     * or the dynamic VirtualEntity wrapper backed by Taxonomy and Attributes.
     *
     * @return EntityModelContract
     */
    public function resolved(): EntityModelContract
    {
        return app(EntityModelResolver::class)->resolve($this);
    }
}
