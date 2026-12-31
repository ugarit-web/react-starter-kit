<?php

namespace Ugarit\Artifacts\Taxonomy\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;

/**
 * Unified factory for Behavior entities and their multilingual translations.
 *
 * @extends Factory<Behavior>
 */
class BehaviorFactory extends Factory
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
        ];
    }
}
