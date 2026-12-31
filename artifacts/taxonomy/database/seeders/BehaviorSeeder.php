<?php

namespace Ugarit\Artifacts\Taxonomy\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;

/**
 * Database seeder for Behavior entities.
 */
class BehaviorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(Behavior::class, 10);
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
                'slug' => 'behavior-1',
                'active' => true,
            ],
            [
                'slug' => 'behavior-2',
                'active' => true,
            ],
        ];
    }
}
