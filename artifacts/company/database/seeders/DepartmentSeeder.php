<?php

namespace Ugarit\Artifacts\Company\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Models\Department;

/**
 * Seeds a few departments under every branch.
 */
class DepartmentSeeder extends Seeder
{
    /**
     * Execute the database seeding process.
     */
    public function run(): void
    {
        Branch::query()->each(fn (Branch $branch) => Department::factory()->count(3)->for($branch)->create());
    }
}
