<?php

namespace Ugarit\Artifacts\Authorization\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * Unified factory for Permission entities and their multilingual translations.
 *
 * @extends Factory<Permission>
 */
class PermissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word() . '.' . $this->faker->unique()->word(),
            'artifact' => 'identity',
            'resource' => 'users',
            'action' => 'view',
            'display_name' => $this->faker->words(2, true),
            'description' => $this->faker->sentence(),
        ];
    }
}
