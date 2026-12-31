<?php

namespace Ugarit\Artifacts\Authorization\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authorization\Models\RolePermission;

/**
 * Database seeder for RolePermission entities.
 */
class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(RolePermission::class, 10);
    }

    /**
     * The fixed records, a translatable attribute given per locale.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function records(): array
    {
        return [
            //
        ];
    }
}
