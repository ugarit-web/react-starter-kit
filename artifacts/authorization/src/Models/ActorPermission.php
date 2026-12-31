<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Eloquent model representing a ActorPermission entity.
 */
class ActorPermission extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'actor_id',
        'permission_id',
        'context_id',
        'is_granted',
        'expires_at',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'actor_id' => 'integer',
        'permission_id' => 'integer',
        'context_id' => 'integer',
        'is_granted' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * The actor the actor permission belongs to.
     *
     * @return BelongsTo<Actor, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(Actor::class);
    }

    /**
     * The permission the actor permission belongs to.
     *
     * @return BelongsTo<Permission, $this>
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class);
    }

    /**
     * The contextual entity (e.g. store, branch, organization) this permission override is scoped to.
     *
     * @return BelongsTo<\Ugarit\Artifacts\Identity\Models\Entity, $this>
     */
    public function context(): BelongsTo
    {
        return $this->belongsTo(\Ugarit\Artifacts\Identity\Models\Entity::class, 'context_id');
    }
}
