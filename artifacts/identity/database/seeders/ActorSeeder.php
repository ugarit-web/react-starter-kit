<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Database\Seeders;

use Heritage\Database\Seeder;

/**
 * Database seeder for Actor entities.
 */
class ActorSeeder extends Seeder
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
