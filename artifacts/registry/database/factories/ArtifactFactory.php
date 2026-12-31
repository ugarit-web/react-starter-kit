<?php

namespace Ugarit\Artifacts\Registry\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * Unified factory for Artifact entities and their multilingual translations.
 *
 * @extends Factory<Artifact>
 */
class ArtifactFactory extends Factory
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
            'artifact_type' => $this->faker->words(2, true),
            'version' => $this->faker->words(2, true),
            'is_enabled' => true,
            'name' => $this->faker->words(2, true),
            'description' => $this->faker->paragraph(),
        ];
    }
}
