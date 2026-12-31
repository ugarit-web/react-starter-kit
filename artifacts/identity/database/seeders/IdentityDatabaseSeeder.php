<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Master database seeder for the Identity artifact.
 *
 * Seeds baseline individual, store, and operational actor entities
 * adhering to the unified entity architectural pattern.
 */
class IdentityDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // 1. Ensure required taxonomy types are seeded
        $this->call(\Ugarit\Artifacts\Taxonomy\Database\Seeders\TypeSeeder::class);

        // 2. Resolve canonical taxonomy types
        $individualType = Type::forModel('entity')->where('slug', 'individual')->first();
        $storeType = Type::forModel('entity')->where('slug', 'store')->first();
        $companyType = Type::forModel('entity')->where('slug', 'company')->first();
        $storeOwnerType = Type::forModel('actor')->where('slug', 'store_owner')->first();
        $ownerType = Type::forModel('actor')->where('slug', 'owner')->first();

        // 3. Seed primary administrator human entity
        $adminEntity = Entity::firstOrCreate([
            'id' => 1,
        ], [
            'entity_type_id' => $individualType?->id ?? 1,
            'status' => 'active',
        ]);

        // 4. Seed flagship store entity
        $storeEntity = Entity::firstOrCreate([
            'id' => 2,
        ], [
            'entity_type_id' => $storeType?->id ?? 2,
            'status' => 'active',
        ]);

        // 5. Seed default system-owner organization entity (virtual company model)
        $companyEntity = null;
        if ($companyType) {
            $companyEntity = Entity::firstOrCreate([
                'id' => 3,
            ], [
                'entity_type_id' => $companyType->id,
                'status' => 'active',
            ]);
        }

        // 6. Seed operational actor linking the administrator to the flagship store
        if ($storeOwnerType) {
            $actor = Actor::firstOrNew([
                'entity_id' => $adminEntity->id,
                'context_id' => $storeEntity->id,
                'actor_type_id' => $storeOwnerType->id,
            ]);

            $actor->is_active = true;
            $actor->setTranslation('display_name', [
                'en' => 'Store Owner',
                'ar' => 'مالك المتجر',
            ]);
            $actor->setTranslation('bio', [
                'en' => 'Principal owner and administrator of the flagship store.',
                'ar' => 'المالك والمدير الرئيسي للمتجر النموذجي.',
            ]);
            $actor->save();
        }

        // 7. Seed operational actor linking the administrator as owner of the system company entity
        if ($companyEntity && $ownerType) {
            $ownerActor = Actor::firstOrNew([
                'entity_id' => $adminEntity->id,
                'context_id' => $companyEntity->id,
                'actor_type_id' => $ownerType->id,
            ]);

            $ownerActor->is_active = true;
            $ownerActor->setTranslation('display_name', [
                'en' => 'System Owner',
                'ar' => 'مالك النظام',
            ]);
            $ownerActor->setTranslation('bio', [
                'en' => 'Primary owner and administrator of the default system entity.',
                'ar' => 'المالك والمدير الرئيسي للجهة الافتراضية صاحبة النظام.',
            ]);
            $ownerActor->save();
        }
    }
}
