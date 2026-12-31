<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Database\Seeders;

use Heritage\Database\Seeder;
use Heritage\Support\Carbon;
use Heritage\Support\Str;
use Ugarit\Artifacts\Authentication\Models\Credential;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Models\Password;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;
use Ugarit\Artifacts\Users\Models\User;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Entrypoint seeder for the Authentication artifact.
 */
class AuthenticationDatabaseSeeder extends Seeder
{
    /**
     * Run the authentication artifact database seeders.
     *
     * @return void
     */
    public function run(): void
    {
        // Ensure prerequisite taxonomy types and identity records exist
        $this->call(\Ugarit\Artifacts\Taxonomy\Database\Seeders\TaxonomyDatabaseSeeder::class);
        $this->call(\Ugarit\Artifacts\Identity\Database\Seeders\IdentityDatabaseSeeder::class);

        // Resolve the canonical admin user from Identity
        $adminUser = User::where('username', 'admin')->first();

        if (! $adminUser) {
            return;
        }

        // 1. Set central password with enterprise governance
        $adminPassword = Password::where('user_id', $adminUser->entity_id)
            ->where('is_current', true)
            ->first();

        if (! $adminPassword) {
            Password::setPassword($adminUser, 'Admin@Ugarit2026!');
        }

        // 2. Register primary password credential
        $passwordType = Type::forModel('credential')->where('slug', 'password')->first();
        if ($passwordType) {
            Credential::firstOrCreate(
                [
                    'user_id' => $adminUser->entity_id,
                    'credential_type_id' => $passwordType->id,
                    'identifier' => $adminUser->username,
                ],
                [
                    'secret' => null,
                    'is_active' => true,
                    'last_used_at' => Carbon::now(),
                ]
            );
        }

        // 3. Register personal API token
        PersonalAccessToken::firstOrCreate(
            [
                'tokenable_type' => User::class,
                'tokenable_id' => $adminUser->entity_id,
                'name' => 'admin-cli-token',
            ],
            [
                'token' => hash('sha256', 'ugarit_pat_' . Str::random(40)),
                'abilities' => json_encode(['*']),
                'last_used_at' => Carbon::now(),
            ]
        );

        // 4. Initial audit log
        LoginAudit::firstOrCreate(
            [
                'user_id' => $adminUser->entity_id,
                'identifier' => $adminUser->username,
                'ip_address' => '127.0.0.1',
            ],
            [
                'user_agent' => 'Ugarit/1.0.0 CLI (Environment Bootstrap)',
                'status' => 'success',
                'failure_reason' => null,
            ]
        );
    }
}
