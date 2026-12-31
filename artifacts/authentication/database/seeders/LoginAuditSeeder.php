<?php

namespace Ugarit\Artifacts\Authentication\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;

/**
 * Database seeder for LoginAudit entities.
 */
class LoginAuditSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The fixed records, then 10 random ones (localized across active locales if translatable)
        $this->seedModel(LoginAudit::class, 10);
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
                'identifier' => 'Identifier 1',
                'ip_address' => 'Ip address 1',
                'user_agent' => 'User agent 1',
                'status' => 'Status 1',
                'failure_reason' => 'Failure reason 1',
            ],
            [
                'identifier' => 'Identifier 2',
                'ip_address' => 'Ip address 2',
                'user_agent' => 'User agent 2',
                'status' => 'Status 2',
                'failure_reason' => 'Failure reason 2',
            ],
        ];
    }
}
