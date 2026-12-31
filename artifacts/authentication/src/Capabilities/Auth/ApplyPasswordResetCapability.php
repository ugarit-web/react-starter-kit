<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Support\Carbon;
use Heritage\Support\Facades\Hash;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Password\PasswordRepositoryInterface;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\PasswordResetToken\PasswordResetTokenRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\Auth\ResetPasswordResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\ResetPasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;
use Ugarit\Artifacts\Contacts\Contracts\Repositories\Contact\ContactRepositoryInterface;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserRepositoryInterface;

/**
 * Class ApplyPasswordResetCapability
 *
 * Execution capability responsible for validating password reset tokens, enforcing anti-reuse
 * governance, superseding old credentials, and persisting security audits strictly through repositories.
 */
class ApplyPasswordResetCapability extends Capability
{
    /**
     * Initialize the capability with required repository dependencies.
     *
     * @param PasswordResetTokenRepositoryInterface $tokens Repository managing password reset tokens.
     * @param UserRepositoryInterface $users Repository managing user accounts.
     * @param ContactRepositoryInterface $contacts Repository managing contact channels.
     * @param PasswordRepositoryInterface $passwords Repository managing password lifecycle and anti-reuse rules.
     * @param LoginAuditRepositoryInterface $audits Repository recording immutable authentication audit trails.
     */
    public function __construct(
        protected PasswordResetTokenRepositoryInterface $tokens,
        protected UserRepositoryInterface $users,
        protected ContactRepositoryInterface $contacts,
        protected PasswordRepositoryInterface $passwords,
        protected LoginAuditRepositoryInterface $audits,
    ) {}

    /**
     * Execute the capability business logic via typed parcel and repository contracts.
     *
     * @param ResetPasswordParcel $data Typed parcel transporting token, email, new password, and client metadata.
     * @return Outcome AuthOutcome carrying the operation result status and user instance on success.
     */
    protected function perform(ResetPasswordParcel $data): Outcome
    {
        $user = $data->user;
        $email = trim((string) $data->email);

        // 1. If user is not pre-resolved, verify reset token and resolve user via repository
        if (! $user) {
            if ($email === '') {
                return AuthOutcome::fromResult(ResetPasswordResult::USER_NOT_FOUND);
            }

            // Retrieve the existing token record strictly through repository
            $record = $this->tokens->findByEmail($email);

            if (! $record) {
                return AuthOutcome::fromResult(ResetPasswordResult::INVALID_TOKEN);
            }

            // Check token expiration (60 minutes default lifecycle)
            if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
                $this->tokens->deleteByEmail($email);

                return AuthOutcome::fromResult(ResetPasswordResult::TOKEN_EXPIRED);
            }

            // Verify cryptographic token hash
            if (! Hash::check((string) $data->token, $record->token)) {
                return AuthOutcome::fromResult(ResetPasswordResult::INVALID_TOKEN);
            }

            // Resolve the user associated with this email via user or contact repositories
            $user = $this->users->findByUsername($email) ?? $this->contacts->findByValue($email)?->entity?->user;

            if (! $user) {
                return AuthOutcome::fromResult(ResetPasswordResult::USER_NOT_FOUND);
            }
        }

        // 2. Enforce anti-reuse governance against recent passwords via password repository
        if ($this->passwords->isReused($user, (string) $data->password, 3)) {
            $this->audits->save(new SaveLoginAuditParcel(
                user_id: $user->entity_id,
                identifier: $user->username,
                status: 'failed',
                failure_reason: 'password_reuse_detected',
                ip_address: $data->ip_address,
                user_agent: $data->user_agent,
            ));

            return AuthOutcome::fromResult(ResetPasswordResult::PASSWORD_REUSED);
        }

        // 3. Update password via repository layer (Argon2id hashing, supersession, active flag)
        $this->passwords->setPassword($user, (string) $data->password);

        // 4. Remove consumed token via repository if email was provided
        if ($email !== '') {
            $this->tokens->deleteByEmail($email);
        }

        // 5. Log successful audit trail
        $this->audits->save(new SaveLoginAuditParcel(
            user_id: $user->entity_id,
            identifier: $user->username,
            status: 'success',
            failure_reason: 'password_reset_successful',
            ip_address: $data->ip_address,
            user_agent: $data->user_agent,
        ));

        return AuthOutcome::fromResult(ResetPasswordResult::SUCCESS, $user);
    }

    /**
     * Backward-compatible helper method delegating cleanly to the capability execution pipeline.
     *
     * @param ResetPasswordParcel $data
     * @return ResetPasswordResult
     */
    public function apply(ResetPasswordParcel $data): ResetPasswordResult
    {
        /** @var AuthOutcome $outcome */
        $outcome = $this->handle($data);

        return $outcome->result ?? ResetPasswordResult::FAILED;
    }

    /**
     * Handle unexpected capability execution failures.
     *
     * @param Throwable $e
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(ResetPasswordResult::FAILED);
    }
}
