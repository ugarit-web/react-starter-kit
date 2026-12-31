<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Support\Facades\Validator;
use Heritage\Validation\ValidationException;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Password\PasswordRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\Auth\ResetPasswordResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\ResetPasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;
use Ugarit\Artifacts\Identity\Concerns\PasswordValidationRules;
use Ugarit\Artifacts\Users\Models\User;
use Ugarit\Fortify\Contracts\UpdatesUserPasswords;

/**
 * Class UpdateUserPasswordCapability
 *
 * Execution capability implementing Fortify's UpdatesUserPasswords contract.
 * Validates current password, enforces anti-reuse rules, and updates password via PasswordRepository.
 */
class UpdateUserPasswordCapability extends Capability implements UpdatesUserPasswords
{
    use PasswordValidationRules;

    /**
     * Initialize capability with password repository and audit contract.
     *
     * @param PasswordRepositoryInterface $passwords Data persistence contract for passwords.
     * @param LoginAuditRepositoryInterface $audits Data persistence contract for audits.
     */
    public function __construct(
        protected PasswordRepositoryInterface $passwords,
        protected LoginAuditRepositoryInterface $audits,
    ) {}

    /**
     * Validate and update the user's password (Fortify contract implementation).
     *
     * @param User $user The authenticated user model.
     * @param array<string, mixed> $input Raw attributes containing current_password and new password.
     * @return void
     *
     * @throws ValidationException When current password or anti-reuse checks fail.
     */
    public function update($user, array $input): void
    {
        Validator::make($input, [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => $this->passwordRules(),
        ], [
            'current_password.current_password' => trans('auth.password'),
        ])->validate();

        $newPassword = (string) $input['password'];

        // Enforce anti-reuse policy via repository
        if ($this->passwords->isReused($user, $newPassword, 3)) {
            $this->audits->save(new SaveLoginAuditParcel(
                user_id: $user->entity_id,
                identifier: $user->username,
                status: 'failed',
                failure_reason: 'password_reuse_detected',
                ip_address: request()?->ip(),
                user_agent: request()?->userAgent(),
            ));

            throw ValidationException::withMessages([
                'password' => [trans('auth.password_reused', [], 'You cannot reuse a recent password. Please choose a new password.')],
            ]);
        }

        // Update password via repository layer
        $this->passwords->setPassword($user, $newPassword);
        $user->unsetRelation('currentPassword');
        $user->unsetRelation('passwords');

        // Record security audit
        $this->audits->save(new SaveLoginAuditParcel(
            user_id: $user->entity_id,
            identifier: $user->username,
            status: 'success',
            failure_reason: 'password_updated',
            ip_address: request()?->ip(),
            user_agent: request()?->userAgent(),
        ));
    }

    /**
     * Execute capability business logic via typed parcel.
     *
     * @param ResetPasswordParcel $data
     * @return Outcome
     */
    protected function perform(ResetPasswordParcel $data): Outcome
    {
        $user = $data->user;

        if (! $user instanceof User) {
            return AuthOutcome::fromResult(ResetPasswordResult::USER_NOT_FOUND);
        }

        $newPassword = (string) $data->password;

        if ($this->passwords->isReused($user, $newPassword, 3)) {
            return AuthOutcome::fromResult(ResetPasswordResult::PASSWORD_REUSED);
        }

        $this->passwords->setPassword($user, $newPassword);

        return AuthOutcome::fromResult(ResetPasswordResult::SUCCESS, $user);
    }

    /**
     * Handle capability execution failure.
     *
     * @param Throwable $e
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(ResetPasswordResult::FAILED);
    }
}
