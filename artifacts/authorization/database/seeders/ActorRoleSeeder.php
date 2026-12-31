<?php

namespace Ugarit\Artifacts\Authorization\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authorization\Models\ActorRole;

/**
 * Database seeder for ActorRole entities.
 */
class ActorRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(ActorRole::class, 10);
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
                'expires_at' => '2026-01-01 09:00:00',
            ],
            [
                'expires_at' => '2026-01-02 09:00:00',
            ],
        ];
    }
}
