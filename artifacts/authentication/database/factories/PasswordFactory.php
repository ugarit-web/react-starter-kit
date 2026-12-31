<?php

namespace Ugarit\Artifacts\Authentication\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Heritage\Support\Carbon;
use Heritage\Support\Facades\Hash;
use Ugarit\Artifacts\Authentication\Models\Password;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Unified factory for Password entities and their multilingual translations.
 *
 * @extends Factory<Password>
 */
class PasswordFactory extends Factory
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
            'hash' => Hash::make('Secret123!'),
            'algorithm' => 'argon2id',
            'is_current' => true,
            'status' => 'active',
            'failed_attempts' => 0,
            'locked_until' => null,
            'expires_at' => null,
            'password_changed_at' => Carbon::now(),
        ];
    }
}
