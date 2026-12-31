<?php

namespace Ugarit\Artifacts\Authorization\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Authorization\Models\ActorPermission;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Unified factory for ActorPermission entities and their multilingual translations.
 *
 * @extends Factory<ActorPermission>
 */
class ActorPermissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'actor_id' => Actor::factory(),
            'permission_id' => Permission::factory(),
            'context_id' => null,
            'is_granted' => true,
            'expires_at' => null,
        ];
    }
}
