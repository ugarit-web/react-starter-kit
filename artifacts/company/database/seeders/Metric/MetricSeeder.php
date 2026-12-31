<?php

namespace Ugarit\Artifacts\Company\Database\Seeders\Metric;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Company\Models\Metric\Metric;

/**
 * Seeds the database with sample metric records.
 */
class MetricSeeder extends Seeder
{
    /**
     * Execute the database seeding process.
     */
    public function run(): void
    {
        // Generate a set of sample metrics for testing or initial data.
        Metric::factory(10)->create();
    }
}
