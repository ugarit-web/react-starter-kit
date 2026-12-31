<?php

namespace Ugarit\Artifacts\Taxonomy\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Taxonomy\Models\Group;

/**
 * Unified factory for Group entities and their multilingual translations.
 *
 * @extends Factory<Group>
 */
class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => $this->faker->unique()->slug(),
            'active' => true,
            'name' => $this->faker->words(2, true),
        ];
    }
}
