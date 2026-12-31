<?php

namespace Ugarit\Artifacts\Authorization\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Authorization\Models\ActorRole;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Unified factory for ActorRole entities and their multilingual translations.
 *
 * @extends Factory<ActorRole>
 */
class ActorRoleFactory extends Factory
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
            'role_id' => Role::factory(),
            'context_id' => null,
            'expires_at' => null,
        ];
    }
}
