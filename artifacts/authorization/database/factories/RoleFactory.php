<?php

namespace Ugarit\Artifacts\Authorization\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * Unified factory for Role entities and their multilingual translations.
 *
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'slug' => $this->faker->unique()->slug(),
            'scope' => 'global',
            'is_system' => false,
            'display_name' => $this->faker->words(2, true),
            'description' => $this->faker->sentence(),
        ];
    }
}
