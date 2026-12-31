<?php

namespace Ugarit\Artifacts\Taxonomy\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Taxonomy\Models\Group;

/**
 * Database seeder for Group entities.
 */
class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(Group::class, 10);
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
                'slug' => 'group-1',
                'active' => true,
                'name' => ['en' => 'Name 1', 'ar' => 'Name 1', 'ar-PS' => 'Name 1'],
            ],
            [
                'slug' => 'group-2',
                'active' => true,
                'name' => ['en' => 'Name 2', 'ar' => 'Name 2', 'ar-PS' => 'Name 2'],
            ],
        ];
    }
}
