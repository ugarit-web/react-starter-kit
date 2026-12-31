<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Database\Seeders;

use Heritage\Database\Seeder;

/**
 * Master database seeder for the Taxonomy artifact.
 */
class TaxonomyDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            TypeSeeder::class,
        ]);
    }
}
