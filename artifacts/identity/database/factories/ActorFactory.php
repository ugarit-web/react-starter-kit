<?php

namespace Ugarit\Artifacts\Identity\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Unified factory for Actor entities and their multilingual translations.
 *
 * @extends Factory<Actor>
 */
class ActorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'entity_id' => Entity::factory(),
            'context_id' => null,
            'actor_type_id' => Type::forModel('actor')->first()?->id ?? Type::factory(['model' => 'actor']),
            'is_active' => true,
            'display_name' => $this->faker->name(),
            'bio' => $this->faker->sentence(),
        ];
    }
}
