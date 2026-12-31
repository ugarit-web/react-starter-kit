<?php

namespace Ugarit\Artifacts\Taxonomy\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Unified factory for Type entities and their multilingual translations.
 *
 * @extends Factory<Type>
 */
class TypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'model' => 'entity',
            'slug' => $this->faker->unique()->slug(),
            'active' => true,
            'name' => $this->faker->words(2, true),
            'description' => $this->faker->paragraph(),
        ];
    }
}
