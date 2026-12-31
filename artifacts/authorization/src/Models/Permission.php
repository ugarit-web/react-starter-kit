<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\HasMany;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Permission entity, with translatable attributes (stored in its
 * translation table) and soft deletion.
 */
class Permission extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'artifact',
        'resource',
        'action',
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
    ];

    /**
     * Fallback mapping for translatable fields.
     *
     * @var array<string, string>
     */
    protected array $translatableFallback = [
    ];

    /**
     * The role permissions of the permission.
     *
     * @return HasMany<RolePermission, $this>
     */
    public function rolePermissions(): HasMany
    {
        return $this->hasMany(RolePermission::class);
    }

    /**
     * The roles that possess this permission.
     *
     * @return \Heritage\Database\Eloquent\Relations\BelongsToMany<Role, $this>
     */
    public function roles(): \Heritage\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions', 'permission_id', 'role_id');
    }

    /**
     * The actor permissions of the permission.
     *
     * @return HasMany<ActorPermission, $this>
     */
    public function actorPermissions(): HasMany
    {
        return $this->hasMany(ActorPermission::class);
    }
}
