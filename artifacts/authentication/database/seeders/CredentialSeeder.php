<?php

namespace Ugarit\Artifacts\Authentication\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authentication\Models\Credential;

/**
 * Database seeder for Credential entities.
 */
class CredentialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(Credential::class, 10);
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
                'identifier' => 'Identifier 1',
                'secret' => 'Secret 1',
                'is_active' => true,
                'expires_at' => '2026-01-01 09:00:00',
                'last_used_at' => '2026-01-01 09:00:00',
            ],
            [
                'identifier' => 'Identifier 2',
                'secret' => 'Secret 2',
                'is_active' => true,
                'expires_at' => '2026-01-02 09:00:00',
                'last_used_at' => '2026-01-02 09:00:00',
            ],
        ];
    }
}
