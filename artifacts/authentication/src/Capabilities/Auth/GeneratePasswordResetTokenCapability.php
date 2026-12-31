<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Support\Facades\Hash;
use Heritage\Support\Str;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\PasswordResetToken\PasswordResetTokenRepositoryInterface;
use Ugarit\Artifacts\Authentication\Parcels\Auth\ForgotPasswordParcel;

/**
 * Class GeneratePasswordResetTokenCapability
 *
 * Execution capability responsible for generating cryptographically secure, time-limited
 * password reset tokens and persisting their hashes strictly through the token repository.
 */
class GeneratePasswordResetTokenCapability extends Capability
{
    /**
     * Initialize the capability with the password reset token repository contract.
     *
     * @param PasswordResetTokenRepositoryInterface $tokens Data persistence repository contract.
     */
    public function __construct(
        protected PasswordResetTokenRepositoryInterface $tokens,
    ) {}

    /**
     * Execute the capability business logic via typed parcel and repository layer.
     *
     * @param ForgotPasswordParcel $data Typed parcel transporting the recipient email identifier.
     * @return Outcome Result envelope carrying the plain token string and email address.
     */
    protected function perform(ForgotPasswordParcel $data): Outcome
    {
        $email = trim((string) $data->identifier);

        $plainToken = Str::random(64);
        $tokenHash = Hash::make($plainToken);

        // Persist token hash strictly via repository
        $this->tokens->createOrUpdateToken($email, $tokenHash);

        return Outcome::success([
            'token' => $plainToken,
            'email' => $email,
        ]);
    }

    /**
     * Backward-compatible helper method delegating cleanly to the capability execution pipeline.
     *
     * @param string $email Recipient email address.
     * @return string The plain token string to be delivered to the user.
     */
    public function generate(string $email): string
    {
        $outcome = $this->handle(new ForgotPasswordParcel($email));

        return (string) ($outcome->data['token'] ?? '');
    }

    /**
     * Handle unexpected capability execution failures.
     *
     * @param Throwable $e
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return Outcome::failure();
    }
}

