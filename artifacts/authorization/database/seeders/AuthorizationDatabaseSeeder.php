<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Entrypoint seeder for the Authorization artifact.
 *
 * Coordinates seeding of canonical roles, system-wide permissions,
 * role-permission mappings, and initial administrator role assignments.
 */
class AuthorizationDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // 1. Ensure prerequisites exist
        $this->call(\Ugarit\Artifacts\Taxonomy\Database\Seeders\TaxonomyDatabaseSeeder::class);
        $this->call(\Ugarit\Artifacts\Identity\Database\Seeders\IdentityDatabaseSeeder::class);
        $this->call(\Ugarit\Artifacts\Authentication\Database\Seeders\AuthenticationDatabaseSeeder::class);

        // 2. Seed canonical roles and permissions
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);

        // 3. Resolve seeded roles
        $superAdmin = Role::where('slug', 'super-admin')->first();
        $storeOwner = Role::where('slug', 'store-owner')->first();
        $storeManager = Role::where('slug', 'store-manager')->first();
        $cashier = Role::where('slug', 'cashier')->first();

        // 4. Map permissions to Super Admin (unrestricted full access)
        if ($superAdmin) {
            $allPermissions = Permission::all();
            $superAdmin->givePermissionTo($allPermissions);
        }

        // 5. Map permissions to Store Owner
        if ($storeOwner) {
            $ownerPermissions = Permission::whereIn('name', [
                'identity.store.manage',
                'identity.actor.view',
                'identity.actor.manage',
                'identity.contact.manage',
                'authentication.audit.view',
                'authorization.role.view',
                'authorization.assignment.manage',
            ])->get();

            $storeOwner->givePermissionTo($ownerPermissions);
        }

        // 6. Map permissions to Store Manager
        if ($storeManager) {
            $managerPermissions = Permission::whereIn('name', [
                'identity.actor.view',
                'identity.contact.manage',
                'authentication.audit.view',
            ])->get();

            $storeManager->givePermissionTo($managerPermissions);
        }

        // 7. Assign Super Admin role to the primary administrator actor
        $adminActor = Actor::first();
        if ($adminActor && $superAdmin) {
            $adminActor->assignRole($superAdmin);
        }
    }
}
