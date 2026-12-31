<?php

namespace Ugarit\Artifacts\Authentication\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Unified factory for LoginAudit entities and their multilingual translations.
 *
 * @extends Factory<LoginAudit>
 */
class LoginAuditFactory extends Factory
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
            'identifier' => $this->faker->userName(),
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => 'UgaritClient/1.0',
            'status' => 'success',
            'failure_reason' => null,
        ];
    }
}
