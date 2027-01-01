<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Database\Seeders;

use Heritage\Database\Seeder;

/**
 * Master database seeder for the Contacts artifact domain.
 */
class ContactsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            ContactSeeder::class,
        ]);
    }
}

