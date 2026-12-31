<?php

namespace Ugarit\Artifacts\Company\Database\Seeders\Sector;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Company\Models\Sector\Sector;

/**
 * Seeds the database with sample sector records.
 */
class SectorSeeder extends Seeder
{
    /**
     * Execute the database seeding process.
     */
    public function run(): void
    {
        // Generate a set of sample sectors for testing or initial data.
        Sector::factory(10)->create();
    }
}
