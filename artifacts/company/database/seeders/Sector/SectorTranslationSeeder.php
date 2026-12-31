<?php

namespace Ugarit\Artifacts\Company\Database\Seeders\Sector;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Company\Models\Sector\SectorTranslation;

/**
 * Seeds the database with sample sector translations.
 */
class SectorTranslationSeeder extends Seeder
{
    /**
     * Execute the database seeding process.
     */
    public function run(): void
    {
        // Generate localized sector names for testing and development.
        SectorTranslation::factory(20)->create();
    }
}
