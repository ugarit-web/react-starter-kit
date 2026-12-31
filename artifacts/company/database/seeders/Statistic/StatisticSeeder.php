<?php

namespace Ugarit\Artifacts\Company\Database\Seeders\Statistic;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;

/**
 * Seeds the database with sample statistic records.
 */
class StatisticSeeder extends Seeder
{
    /**
     * Execute the database seeding process.
     */
    public function run(): void
    {
        // Generate a set of sample statistics for testing or initial data.
        Statistic::factory(10)->create();
    }
}
