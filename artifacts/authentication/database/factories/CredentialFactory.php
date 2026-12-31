<?php

namespace Ugarit\Artifacts\Authentication\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Authentication\Models\Credential;
use Ugarit\Artifacts\Users\Models\User;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Unified factory for Credential entities and their multilingual translations.
 *
 * @extends Factory<Credential>
 */
class CredentialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'credential_type_id' => Type::forModel('credential')->first()?->id ?? Type::factory(['model' => 'credential']),
            'identifier' => $this->faker->unique()->userName(),
            'secret' => null,
            'is_active' => true,
            'expires_at' => null,
            'last_used_at' => null,
        ];
    }
}
