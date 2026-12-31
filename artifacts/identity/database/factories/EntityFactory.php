<?php

namespace Ugarit\Artifacts\Identity\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Unified factory for Entity entities and their multilingual translations.
 *
 * @extends Factory<Entity>
 */
class EntityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'entity_type_id' => Type::forModel('entity')->first()?->id ?? Type::factory(['model' => 'entity']),
            'status' => 'active',
        ];
    }
}
