<?php

namespace Ugarit\Artifacts\Authentication\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;

/**
 * Database seeder for PersonalAccessToken entities.
 */
class PersonalAccessTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(PersonalAccessToken::class, 10);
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
                'tokenable_type' => 'Tokenable type 1',
                'name' => 'Name 1',
                'token' => 'Token 1',
                'abilities' => 'Abilities 1',
                'last_used_at' => '2026-01-01 09:00:00',
                'expires_at' => '2026-01-01 09:00:00',
            ],
            [
                'tokenable_type' => 'Tokenable type 2',
                'name' => 'Name 2',
                'token' => 'Token 2',
                'abilities' => 'Abilities 2',
                'last_used_at' => '2026-01-02 09:00:00',
                'expires_at' => '2026-01-02 09:00:00',
            ],
        ];
    }
}
