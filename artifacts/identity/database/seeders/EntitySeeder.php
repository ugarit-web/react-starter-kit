<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Database\Seeders;

use Heritage\Database\Seeder;

/**
 * Database seeder for Entity entities.
 */
class EntitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call(IdentityDatabaseSeeder::class);
    }
}
