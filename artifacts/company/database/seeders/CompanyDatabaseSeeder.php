<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Database\Seeders;

use Heritage\Database\Seeder;

/**
 * Class CompanyDatabaseSeeder
 *
 * Master seeder for the Company domain artifact.
 */
class CompanyDatabaseSeeder extends Seeder
{
    /**
     * Run the company database seeds.
     */
    public function run(): void
    {
        $this->call(BranchSeeder::class);
        $this->call(DepartmentSeeder::class);
    }
}
