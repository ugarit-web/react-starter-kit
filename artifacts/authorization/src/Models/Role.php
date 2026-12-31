<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\HasMany;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Role entity, with translatable attributes (stored in its
 * translation table) and soft deletion.
 */
class Role extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'scope',
        'is_system',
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
        'is_system' => 'boolean',
    ];

    /**
     * Fallback mapping for translatable fields.
     *
     * @var array<string, string>
     */
    protected array $translatableFallback = [
        'display_name' => 'slug',
    ];

    /**
     * The role permissions of the role.
     *
     * @return HasMany<RolePermission, $this>
     */
    public function rolePermissions(): HasMany
    {
        return $this->hasMany(RolePermission::class);
    }

    /**
     * The permissions assigned to this role.
     *
     * @return \Heritage\Database\Eloquent\Relations\BelongsToMany<Permission, $this>
     */
    public function permissions(): \Heritage\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id');
    }

    /**
     * The actor roles of the role.
     *
     * @return HasMany<ActorRole, $this>
     */
    public function actorRoles(): HasMany
    {
        return $this->hasMany(ActorRole::class);
    }

    /**
     * Grant a permission or collection of permissions to this role.
     *
     * @param Permission|string|iterable<Permission|string> $permission
     * @return self
     */
    public function givePermissionTo(Permission|string|iterable $permission): self
    {
        if (is_iterable($permission)) {
            foreach ($permission as $perm) {
                $this->givePermissionTo($perm);
            }

            return $this;
        }

        $perm = is_string($permission)
            ? Permission::where('name', $permission)->firstOrFail()
            : $permission;

        $this->permissions()->syncWithoutDetaching([$perm->id]);

        return $this;
    }

    /**
     * Revoke a permission or collection of permissions from this role.
     *
     * @param Permission|string|iterable<Permission|string> $permission
     * @return self
     */
    public function revokePermissionTo(Permission|string|iterable $permission): self
    {
        if (is_iterable($permission)) {
            foreach ($permission as $perm) {
                $this->revokePermissionTo($perm);
            }

            return $this;
        }

        $perm = is_string($permission)
            ? Permission::where('name', $permission)->first()
            : $permission;

        if ($perm) {
            $this->permissions()->detach($perm->id);
        }

        return $this;
    }

    /**
     * Determine if this role has the given permission.
     *
     * @param Permission|string $permission
     * @return bool
     */
    public function hasPermissionTo(Permission|string $permission): bool
    {
        $name = is_string($permission) ? $permission : $permission->name;

        return $this->permissions()->where('name', $name)->exists();
    }
}
