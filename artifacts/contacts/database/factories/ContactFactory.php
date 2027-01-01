<?php

namespace Ugarit\Artifacts\Contacts\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Contacts\Models\Contact;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Unified factory for Contact entities and their multilingual translations.
 *
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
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
            'contact_type_id' => Type::factory(),
            'contact_value' => $this->faker->words(2, true),
            'is_primary' => true,
            'is_verified' => true,
        ];
    }
}
