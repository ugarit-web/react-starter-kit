<?php

namespace Ugarit\Artifacts\Company\Database\Seeders\Statistic;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Company\Models\Statistic\StatisticTranslation;

/**
 * Seeds the database with sample statistic translations.
 */
class StatisticTranslationSeeder extends Seeder
{
    /**
     * Execute the database seeding process.
     */
    public function run(): void
    {
        // Generate localized statistic names for testing and development.
        StatisticTranslation::factory(20)->create();
    }
}
