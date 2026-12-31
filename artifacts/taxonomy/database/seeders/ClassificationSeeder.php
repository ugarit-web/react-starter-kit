<?php

namespace Ugarit\Artifacts\Taxonomy\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Taxonomy\Models\Classification;

/**
 * Database seeder for Classification entities.
 */
class ClassificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(Classification::class, 10);
    }

    /**
     * The fixed records, a translatable attribute given per locale.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function records(): array
    {
        return [
            [
                'active' => true,
            ],
            [
                'active' => true,
            ],
        ];
    }
}
