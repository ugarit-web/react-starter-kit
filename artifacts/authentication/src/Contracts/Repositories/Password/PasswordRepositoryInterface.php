<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Contracts\Repositories\Password;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\Password;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Interface PasswordRepositoryInterface
 *
 * Repository contract for centralized password management and security governance:
 * - Persisting active Argon2id passwords with historical supersession.
 * - Enforcing anti-password reuse policies.
 * - Brute-force attempt tracking and account lockout control.
 *
 * @extends ModelRepositoryInterface<Password>
 */
interface PasswordRepositoryInterface extends ModelRepositoryInterface
{
    /**
     * Set and activate a new password for a user, superseding previous active passwords.
     *
     * @param User|int $user Target user model or entity id.
     * @param string $plainText Plain-text password to hash and store.
     * @param array<string, mixed> $options Custom hashing or status options.
     * @return Password The newly persisted active password record.
     */
    public function setPassword(User|int $user, string $plainText, array $options = []): Password;

    /**
     * Verify whether a plain-text password was recently used by the given user.
     *
     * @param User|int $user Target user model or entity id.
     * @param string $plainText Candidate password to verify.
     * @param int $limit Number of recent historical passwords to evaluate.
     * @return bool True if candidate password was used within the historical window.
     */
    public function isReused(User|int $user, string $plainText, int $limit = 5): bool;

    /**
     * Retrieve the currently active password record for a specific user.
     *
     * @param int $userId Target user entity id.
     * @return Password|null
     */
    public function findCurrentByUserId(int $userId): ?Password;

    /**
     * Record a failed password attempt and conditionally trigger lockout.
     *
     * @param Password $password Password record to update.
     * @param int $maxAttempts Threshold for triggering lockout.
     * @param int $lockoutMinutes Lockout duration in minutes.
     * @return void
     */
    public function recordFailedAttempt(Password $password, int $maxAttempts = 5, int $lockoutMinutes = 15): void;

    /**
     * Reset failed authentication attempts counter upon successful login.
     *
     * @param Password $password
     * @return void
     */
    public function resetFailedAttempts(Password $password): void;
}
