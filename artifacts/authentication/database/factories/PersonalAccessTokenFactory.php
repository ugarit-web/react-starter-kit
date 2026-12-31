<?php

namespace Ugarit\Artifacts\Authentication\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Unified factory for PersonalAccessToken entities and their multilingual translations.
 *
 * @extends Factory<PersonalAccessToken>
 */
class PersonalAccessTokenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tokenable_type' => User::class,
            'tokenable_id' => User::factory(),
            'name' => 'default',
            'token' => $this->faker->unique()->sha256(),
            'abilities' => '["*"]',
            'last_used_at' => null,
            'expires_at' => null,
        ];
    }
}
