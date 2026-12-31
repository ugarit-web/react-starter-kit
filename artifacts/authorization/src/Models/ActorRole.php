<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Eloquent model representing a ActorRole entity.
 */
class ActorRole extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'actor_id',
        'role_id',
        'context_id',
        'expires_at',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'actor_id' => 'integer',
        'role_id' => 'integer',
        'context_id' => 'integer',
        'expires_at' => 'datetime',
    ];

    /**
     * The actor the actor role belongs to.
     *
     * @return BelongsTo<Actor, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(Actor::class);
    }

    /**
     * The role the actor role belongs to.
     *
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * The contextual entity (e.g. store, branch, organization) this role is scoped to.
     *
     * @return BelongsTo<\Ugarit\Artifacts\Identity\Models\Entity, $this>
     */
    public function context(): BelongsTo
    {
        return $this->belongsTo(\Ugarit\Artifacts\Identity\Models\Entity::class, 'context_id');
    }
}
