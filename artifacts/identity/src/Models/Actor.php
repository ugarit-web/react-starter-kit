<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Models;

use DateTimeInterface;
use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\Relations\BelongsToMany;
use Heritage\Database\Eloquent\Relations\HasMany;
use Heritage\Database\Eloquent\SoftDeletes;
use Heritage\Support\Carbon;
use Ugarit\Artifacts\Authorization\Models\ActorPermission;
use Ugarit\Artifacts\Authorization\Models\ActorRole;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Eloquent model representing an Actor entity, with translatable attributes (stored in its
 * translation table) and soft deletion.
 */
class Actor extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'entity_id',
        'context_id',
        'actor_type_id',
        'is_active',
    ];

    /**
     * Translatable attribute keys handled by the translation layer.
     *
     * @var list<string>
     */
    protected array $translatable = [
        'display_name',
        'bio',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'entity_id' => 'integer',
        'context_id' => 'integer',
        'actor_type_id' => 'integer',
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
     * The entity the actor belongs to.
     *
     * @return BelongsTo<Entity, $this>
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * The operational context entity (e.g. store) this actor belongs to.
     *
     * @return BelongsTo<Entity, $this>
     */
    public function context(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'context_id', 'id');
    }

    /**
     * The taxonomy type defining this actor's actor type.
     *
     * @return BelongsTo<Type, $this>
     */
    public function actorType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'actor_type_id')
            ->where('model', 'actor');
    }

    /**
     * Roles assigned to this operational actor.
     *
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'actor_roles', 'actor_id', 'role_id')
            ->withPivot(['context_id', 'expires_at']);
    }

    /**
     * Pivot records for assigned roles.
     *
     * @return HasMany<ActorRole, $this>
     */
    public function actorRoles(): HasMany
    {
        return $this->hasMany(ActorRole::class, 'actor_id');
    }

    /**
     * Direct permission overrides assigned to this actor.
     *
     * @return HasMany<ActorPermission, $this>
     */
    public function actorPermissions(): HasMany
    {
        return $this->hasMany(ActorPermission::class, 'actor_id');
    }

    /**
     * Assign a role to this actor with optional context scope and expiry.
     *
     * @param Role|string $role
     * @param int|null $contextId
     * @param DateTimeInterface|null $expiresAt
     * @return ActorRole
     */
    public function assignRole(Role|string $role, ?int $contextId = null, ?DateTimeInterface $expiresAt = null): ActorRole
    {
        $roleModel = is_string($role)
            ? Role::where('name', $role)->orWhere('slug', $role)->firstOrFail()
            : $role;

        return ActorRole::updateOrCreate(
            [
                'actor_id' => $this->id,
                'role_id' => $roleModel->id,
                'context_id' => $contextId,
            ],
            [
                'expires_at' => $expiresAt,
            ]
        );
    }

    /**
     * Remove a role assignment from this actor.
     *
     * @param Role|string $role
     * @param int|null $contextId
     * @return void
     */
    public function removeRole(Role|string $role, ?int $contextId = null): void
    {
        $roleModel = is_string($role)
            ? Role::where('name', $role)->orWhere('slug', $role)->first()
            : $role;

        if ($roleModel) {
            ActorRole::where('actor_id', $this->id)
                ->where('role_id', $roleModel->id)
                ->where('context_id', $contextId)
                ->delete();
        }
    }

    /**
     * Check if the actor has a specific role, taking context and expiry into account.
     *
     * @param Role|string $role
     * @param int|null $contextId
     * @return bool
     */
    public function hasRole(Role|string $role, ?int $contextId = null): bool
    {
        $roleSlug = is_string($role) ? $role : ($role->slug ?? $role->name);

        return $this->actorRoles()
            ->whereHas('role', function ($query) use ($roleSlug) {
                $query->where('slug', $roleSlug)->orWhere('name', $roleSlug);
            })
            ->where(function ($query) use ($contextId) {
                $query->whereNull('context_id');
                if ($contextId !== null) {
                    $query->orWhere('context_id', $contextId);
                }
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Carbon::now());
            })
            ->exists();
    }

    /**
     * Check if the actor has a specific permission, checking direct overrides first then roles.
     *
     * @param Permission|string $permission
     * @param int|null $contextId
     * @return bool
     */
    public function hasPermission(Permission|string $permission, ?int $contextId = null): bool
    {
        $permName = is_string($permission) ? $permission : $permission->name;

        // 1. Direct permission override check (is_granted = false explicitly denies)
        $directOverride = $this->actorPermissions()
            ->whereHas('permission', function ($query) use ($permName) {
                $query->where('name', $permName);
            })
            ->where(function ($query) use ($contextId) {
                $query->whereNull('context_id');
                if ($contextId !== null) {
                    $query->orWhere('context_id', $contextId);
                }
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Carbon::now());
            })
            ->latest('id')
            ->first();

        if ($directOverride !== null) {
            return (bool) $directOverride->is_granted;
        }

        // 2. Role permissions check
        return $this->actorRoles()
            ->where(function ($query) use ($contextId) {
                $query->whereNull('context_id');
                if ($contextId !== null) {
                    $query->orWhere('context_id', $contextId);
                }
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Carbon::now());
            })
            ->whereHas('role.permissions', function ($query) use ($permName) {
                $query->where('name', $permName);
            })
            ->exists();
    }
}
