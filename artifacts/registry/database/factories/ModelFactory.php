<?php

namespace Ugarit\Artifacts\Registry\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * Unified factory for Model entities and their multilingual translations.
 *
 * @extends Factory<Model>
 */
class ModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed> The default attribute values for the Model factory.
     */
    public function definition(): array
    {
        // Select an existing artifact ID or create a new parent artifact record
        $artifactId = Artifact::query()->inRandomOrder()->value('id') ?? Artifact::factory();

        return [
            'artifact_id' => $artifactId,
            'name' => $this->faker->unique()->lexify('model_??????'),
            'class_path' => 'Ugarit\\Artifacts\\' . ucfirst($this->faker->unique()->word()) . '\\Models\\' . ucfirst($this->faker->unique()->word()),
            'is_active' => true,
            'display_name' => $this->faker->words(2, true),
            'description' => $this->faker->paragraph(),
        ];
    }
}

