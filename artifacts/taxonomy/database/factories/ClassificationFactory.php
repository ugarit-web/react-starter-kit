<?php

namespace Ugarit\Artifacts\Taxonomy\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Taxonomy\Models\Classification;

/**
 * Unified factory for Classification entities and their multilingual translations.
 *
 * @extends Factory<Classification>
 */
class ClassificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'active' => true,
        ];
    }
}
