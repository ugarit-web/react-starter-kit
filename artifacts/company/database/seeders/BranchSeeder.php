<?php

namespace Ugarit\Artifacts\Company\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Seeds the database with branch records and their multilingual translations.
 */
class BranchSeeder extends Seeder
{
    /**
     * Execute the database seeding process.
     */
    public function run(): void
    {
        // 1. Seed initial primary branch with explicit localized translations (idempotent)
        if (! Branch::where('slug', 'headquarters')->exists()) {
            Branch::factory()->withTranslations([
                'ar' => ['name' => 'المقر الرئيسي'],
                'en' => ['name' => 'Headquarters'],
            ])->create([
                'slug' => 'headquarters',
                'active' => true,
            ]);
        }

        // 2. Generate sample branch records (automatically localized across all active locales)
        Branch::factory()->count(10)->create();
    }
}
