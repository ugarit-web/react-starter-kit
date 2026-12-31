<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity;

use Heritage\Support\Artifact;

/**
 * Artifact registration for the Ugarit Identity domain.
 *
 * Identity owns the canonical User entity and all user-centric data:
 * account attributes, profile information, passkeys, two-factor secrets,
 * and credential infrastructure. It does NOT own authentication flows
 * (those live in the Authentication artifact) nor access-control logic
 * (those live in the Authorization artifact).
 */
return new class extends Artifact
{
    /**
     * The unique identifier for this artifact.
     */
    public string $id = 'identity';

    /**
     * Human-readable name shown in the Ugarit dashboard and CLI.
     */
    public string $name = 'Identity Domain';

    /**
     * Semantic version following the Ugarit versioning standard (1.00.00).
     */
    public string $version = '1.00.00';

    /**
     * Technical capabilities provided by this artifact.
     *
     * Each key is a capability identifier; the value is a human-readable description
     * used for dependency resolution and documentation generation.
     *
     * @var array<string, string>
     */
    public array $capabilities = [
        'users'      => 'Canonical User entity: accounts, credentials, and core attributes',
        'passkeys'   => 'WebAuthn and biometric credential storage and management',
        'two_factor' => 'Two-factor TOTP secret storage and recovery code management',
        'profile'    => 'Profile detail management, avatar handling, and account deactivation',
    ];

    /**
     * Service providers registered by this artifact into the application IoC container.
     *
     * @var array<int, class-string<\Heritage\Support\ServiceProvider>>
     */
    public array $providers = [
        Providers\IdentityServiceProvider::class,
    ];

    /**
     * Artifact bootstrap logic executed after all providers are loaded.
     *
     * @return void
     */
    public function boot(): void
    {
        // Identity artifact bootstrap logic
    }
};
