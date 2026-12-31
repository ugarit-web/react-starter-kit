<?php

namespace Ugarit\Artifacts\Authentication\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authentication\Models\Password;

/**
 * Database seeder for Password entities.
 */
class PasswordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(Password::class, 10);
    }

    /**
     * The fixed records, a translatable attribute given per locale.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function records(): array
    {
        return [
            [
                'hash' => 'Hash 1',
                'algorithm' => 'Algorithm 1',
                'is_current' => true,
                'status' => 'Status 1',
                'failed_attempts' => 1,
                'locked_until' => '2026-01-01 09:00:00',
                'expires_at' => '2026-01-01 09:00:00',
                'password_changed_at' => '2026-01-01 09:00:00',
            ],
            [
                'hash' => 'Hash 2',
                'algorithm' => 'Algorithm 2',
                'is_current' => true,
                'status' => 'Status 2',
                'failed_attempts' => 2,
                'locked_until' => '2026-01-02 09:00:00',
                'expires_at' => '2026-01-02 09:00:00',
                'password_changed_at' => '2026-01-02 09:00:00',
            ],
        ];
    }
}
