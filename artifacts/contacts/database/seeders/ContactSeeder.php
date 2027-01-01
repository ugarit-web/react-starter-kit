<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Contacts\Models\Contact;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Database seeder for Contacts.
 */
class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminEntity = Entity::find(1);
        $emailType = Type::forModel('contact')->where('slug', 'email')->first();
        $phoneType = Type::forModel('contact')->where('slug', 'phone')->first();

        if ($adminEntity) {
            if ($emailType) {
                Contact::firstOrCreate([
                    'entity_id' => $adminEntity->id,
                    'contact_type_id' => $emailType->id,
                    'contact_value' => 'admin@ugarit.io',
                ], [
                    'is_primary' => true,
                    'is_verified' => true,
                ]);
            }

            if ($phoneType) {
                Contact::firstOrCreate([
                    'entity_id' => $adminEntity->id,
                    'contact_type_id' => $phoneType->id,
                    'contact_value' => '+970599000000',
                ], [
                    'is_primary' => false,
                    'is_verified' => true,
                ]);
            }
        }

        // Seed official contact channels for the default system-owner company entity (id = 3)
        $companyEntity = Entity::find(3);
        if ($companyEntity) {
            if ($emailType) {
                Contact::firstOrCreate([
                    'entity_id' => $companyEntity->id,
                    'contact_type_id' => $emailType->id,
                    'contact_value' => 'info@ugarit.io',
                ], [
                    'is_primary' => true,
                    'is_verified' => true,
                ]);
            }

            if ($phoneType) {
                Contact::firstOrCreate([
                    'entity_id' => $companyEntity->id,
                    'contact_type_id' => $phoneType->id,
                    'contact_value' => '+970599000001',
                ], [
                    'is_primary' => false,
                    'is_verified' => true,
                ]);
            }
        }
    }
}
