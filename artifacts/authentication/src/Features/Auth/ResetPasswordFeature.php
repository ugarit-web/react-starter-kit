<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Features\Auth;

use Heritage\Features\Feature;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Heritage\Support\Facades\Validator;
use Heritage\Validation\ValidationException;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\ApplyPasswordResetCapability;
use Ugarit\Artifacts\Authentication\Enums\Auth\ResetPasswordResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\ResetPasswordParcel;
use Ugarit\Artifacts\Identity\Concerns\PasswordValidationRules;
use Ugarit\Artifacts\Users\Models\User;
use Ugarit\Fortify\Contracts\ResetsUserPasswords;

/**
 * Class ResetPasswordFeature
 *
 * Feature workflow orchestrating user password resets with strict anti-reuse policy enforcement,
 * central credential lifecycle management, and immutable audit logging.
 */
class ResetPasswordFeature extends Feature implements ResetsUserPasswords
{
    use PasswordValidationRules;

    /**
     * Initialize the feature with the password reset application capability.
     *
     * @param ApplyPasswordResetCapability $applier Capability enforcing tokens and repository updates.
     */
    public function __construct(
        protected ApplyPasswordResetCapability $applier,
    ) {}

    /**
     * Validate and reset the user's password (Fortify ResetsUserPasswords contract bridge).
     *
     * @param User $user The user whose password is being reset.
     * @param array<string, mixed> $input Raw attributes containing new password and confirmation.
     * @return void
     *
     * @throws ValidationException When validation or anti-reuse rules fail.
     */
    public function reset(User $user, array $input): void
    {
        // 1. Validate password rules and confirmation
        $validated = Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        $email = $user->primaryEmail() ?? (string) $user->username;

        // 2. Assemble typed parcel carrying resolved user model
        $parcel = new ResetPasswordParcel(
            token: isset($input['token']) ? (string) $input['token'] : null,
            email: $email,
            password: (string) $validated['password'],
            password_confirmation: isset($input['password_confirmation']) ? (string) $input['password_confirmation'] : null,
            ip_address: request()?->ip(),
            user_agent: request()?->userAgent(),
            user: $user,
        );

        // 3. Delegate to the capability pipeline
        /** @var AuthOutcome $outcome */
        $outcome = $this->handle($parcel);

        if ($outcome->result === ResetPasswordResult::PASSWORD_REUSED) {
            throw ValidationException::withMessages([
                'password' => [trans('auth.password_reused', [], 'You cannot reuse a recent password. Please choose a new password.')],
            ]);
        }

        if (! $outcome->success) {
            throw ValidationException::withMessages([
                'email' => [trans('passwords.token')],
            ]);
        }
    }

    /**
     * Execute the feature workflow returning a structured Outcome.
     *
     * @param Parcel $data Incoming reset password parcel.
     * @return Outcome
     */
    protected function perform(Parcel $data): Outcome
    {
        if (! $data instanceof ResetPasswordParcel) {
            return AuthOutcome::fromResult(ResetPasswordResult::FAILED);
        }

        return $this->applier->handle($data);
    }
}

