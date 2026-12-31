<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Repositories\PasswordResetToken;

use Heritage\Repositories\ModelRepository;
use Heritage\Support\Carbon;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\PasswordResetToken\PasswordResetTokenRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\PasswordResetToken;

/**
 * Persistence of PasswordResetToken records.
 *
 * @extends ModelRepository<PasswordResetToken>
 */
class PasswordResetTokenRepository extends ModelRepository implements PasswordResetTokenRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param PasswordResetToken $model
     */
    public function __construct(PasswordResetToken $model)
    {
        parent::__construct($model);
    }

    /**
     * Store or refresh a password reset token hash for the given email.
     *
     * @param string $email
     * @param string $tokenHash
     * @return PasswordResetToken
     */
    public function createOrUpdateToken(string $email, string $tokenHash): PasswordResetToken
    {
        /** @var PasswordResetToken $record */
        $record = $this->query()->updateOrCreate(
            ['email' => $email],
            [
                'token' => $tokenHash,
                'created_at' => Carbon::now(),
            ]
        );

        return $record;
    }

    /**
     * Locate an existing reset token record by email.
     *
     * @param string $email
     * @return PasswordResetToken|null
     */
    public function findByEmail(string $email): ?PasswordResetToken
    {
        /** @var PasswordResetToken|null $record */
        $record = $this->query()->where('email', $email)->first();

        return $record;
    }

    /**
     * Remove the reset token record associated with the email.
     *
     * @param string $email
     * @return bool
     */
    public function deleteByEmail(string $email): bool
    {
        return (bool) $this->query()->where('email', $email)->delete();
    }
}
