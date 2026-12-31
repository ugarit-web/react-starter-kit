<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Contracts\Repositories\PasswordResetToken;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\PasswordResetToken;

/**
 * Repository contract for PasswordResetToken persistence and lookups.
 *
 * @extends ModelRepositoryInterface<PasswordResetToken>
 */
interface PasswordResetTokenRepositoryInterface extends ModelRepositoryInterface
{
    /**
     * Store or refresh a password reset token hash for the given email.
     *
     * @param string $email
     * @param string $tokenHash
     * @return PasswordResetToken
     */
    public function createOrUpdateToken(string $email, string $tokenHash): PasswordResetToken;

    /**
     * Locate an existing reset token record by email.
     *
     * @param string $email
     * @return PasswordResetToken|null
     */
    public function findByEmail(string $email): ?PasswordResetToken;

    /**
     * Remove the reset token record associated with the email.
     *
     * @param string $email
     * @return bool
     */
    public function deleteByEmail(string $email): bool;
}
