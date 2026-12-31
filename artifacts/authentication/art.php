<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication;

use Heritage\Support\Artifact;

/**
 * Artifact registration for the Ugarit Authentication domain.
 *
 * This artifact owns all authentication flows: login, logout, registration,
 * password reset, email verification, and session/token management.
 * It depends on the Identity artifact for the User model and does NOT own
 * user data — it only orchestrates authentication mechanisms.
 */
return new class extends Artifact
{
    /**
     * The unique identifier for this artifact.
     */
    public string $id = 'authentication';

    /**
     * Human-readable name shown in the Ugarit dashboard and CLI.
     */
    public string $name = 'Authentication Domain';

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
        'login'              => 'Session-based and token-based login flows with rate limiting',
        'logout'             => 'Secure session termination and token revocation',
        'registration'       => 'New account creation with validation and welcome notifications',
        'password_reset'     => 'Secure password reset via signed email links',
        'email_verification' => 'Email address verification with re-send throttling',
        'two_factor'         => 'Two-factor authentication challenge and confirmation flows',
    ];

    /**
     * Service providers registered by this artifact into the application IoC container.
     *
     * @var array<int, class-string<\Heritage\Support\ServiceProvider>>
     */
    public array $providers = [
        Providers\AuthenticationServiceProvider::class,
    ];

    /**
     * Capabilities this artifact consumes from other registered artifacts.
     *
     * The Authentication artifact requires the Identity artifact to resolve
     * the User model and session/token infrastructure.
     *
     * @var array<int, string>
     */
    public array $requires = [
        'identity.users',
        'identity.authentication',
    ];

    /**
     * Artifact bootstrap logic executed after all providers are loaded.
     *
     * @return void
     */
    public function boot(): void
    {
        // Authentication artifact bootstrap — routes and guards are registered
        // via AuthenticationServiceProvider::boot()
    }
};
