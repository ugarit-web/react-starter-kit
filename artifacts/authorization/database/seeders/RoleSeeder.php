<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * Database seeder for canonical system and domain roles.
 */
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        foreach ($this->records() as $record) {
            $role = Role::firstOrNew([
                'slug' => $record['slug'],
            ]);

            $role->name = $record['name'];
            $role->scope = $record['scope'];
            $role->is_system = $record['is_system'];

            $role->setTranslation('display_name', $record['display_name']);
            $role->setTranslation('description', $record['description']);

            $role->save();
        }
    }

    /**
     * The canonical system roles.
     *
     * @return array<int, array<string, mixed>>
     */
    public function records(): array
    {
        return [
            [
                'name' => 'super_admin',
                'slug' => 'super-admin',
                'scope' => 'global',
                'is_system' => true,
                'display_name' => [
                    'en' => 'Super Administrator',
                    'ar' => 'المدير العام للمنظومة',
                ],
                'description' => [
                    'en' => 'Full and unrestricted access across all artifacts, entities, and system configurations.',
                    'ar' => 'صلاحية شاملة وغير مقيدة لكافة موديولات المنظومة والكيانات والإعدادات.',
                ],
            ],
            [
                'name' => 'store_owner',
                'slug' => 'store-owner',
                'scope' => 'store',
                'is_system' => true,
                'display_name' => [
                    'en' => 'Store Owner',
                    'ar' => 'مالك المتجر',
                ],
                'description' => [
                    'en' => 'Commercial and operational owner with complete control over a specific store entity.',
                    'ar' => 'المالك التجاري والتشغيلي الذي يملك الصلاحية الكاملة على متجر محدد.',
                ],
            ],
            [
                'name' => 'store_manager',
                'slug' => 'store-manager',
                'scope' => 'store',
                'is_system' => true,
                'display_name' => [
                    'en' => 'Store Manager',
                    'ar' => 'مدير المتجر',
                ],
                'description' => [
                    'en' => 'Operational management of store catalog, orders, personnel, and daily operations.',
                    'ar' => 'إدارة تشغيلية لطلبات المتجر ومخزونه وموظفيه والعمليات اليومية.',
                ],
            ],
            [
                'name' => 'cashier',
                'slug' => 'cashier',
                'scope' => 'store',
                'is_system' => true,
                'display_name' => [
                    'en' => 'Cashier',
                    'ar' => 'أمين الصندوق',
                ],
                'description' => [
                    'en' => 'Point of sale and retail transaction operations within a store context.',
                    'ar' => 'إجراء معاملات نقاط البيع ومعالجة الفواتير والتحصيل داخل المتجر.',
                ],
            ],
        ];
    }
}
