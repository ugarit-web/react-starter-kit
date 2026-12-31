<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Support\Facades\Hash;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Password\PasswordRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\Auth\LoginResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\VerifyPasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class VerifyUserPasswordCapability
 *
 * Validates a user's password credential against the centralized password repository governance,
 * enforcing brute-force lockout rules and emitting security audit logs.
 */
class VerifyUserPasswordCapability extends Capability
{
    /**
     * Initialize the capability with repository and audit capability contracts.
     *
     * @param PasswordRepositoryInterface $passwords Data access for password records and lockout state.
     * @param RecordLoginAuditCapability $audits Capability for persisting security audit records.
     */
    public function __construct(
        protected PasswordRepositoryInterface $passwords,
        protected RecordLoginAuditCapability $audits,
    ) {}

    /**
     * Execute credential verification business logic through typed parcel and repository contracts.
     *
     * @param VerifyPasswordParcel $data Typed parcel containing user, password, and client request context.
     * @return Outcome AuthOutcome carrying LoginResult and optional User payload.
     */
    protected function perform(VerifyPasswordParcel $data): Outcome
    {
        $user = $data->user;

        if (! $user) {
            return AuthOutcome::fromResult(LoginResult::INVALID_CREDENTIALS);
        }

        // 1. Resolve current active password record via repository contract
        $currentPassword = $this->passwords->findCurrentByUserId($user->entity_id);

        if (! $currentPassword) {
            $this->audits->handle(new SaveLoginAuditParcel(
                user_id: $user->entity_id,
                identifier: $user->username,
                status: 'failed',
                failure_reason: 'no_active_password',
                ip_address: $data->ip_address,
                user_agent: $data->user_agent,
            ));

            return AuthOutcome::fromResult(LoginResult::INVALID_CREDENTIALS);
        }

        // 2. Enforce active brute-force lockout
        if ($currentPassword->isLocked()) {
            $this->audits->handle(new SaveLoginAuditParcel(
                user_id: $user->entity_id,
                identifier: $user->username,
                status: 'failed',
                failure_reason: 'account_locked',
                ip_address: $data->ip_address,
                user_agent: $data->user_agent,
            ));

            return AuthOutcome::fromResult(LoginResult::ACCOUNT_LOCKED);
        }

        // 3. Verify cryptographic password hash
        if (Hash::check($data->password, $currentPassword->hash)) {
            $this->passwords->resetFailedAttempts($currentPassword);

            $this->audits->handle(new SaveLoginAuditParcel(
                user_id: $user->entity_id,
                identifier: $user->username,
                status: 'success',
                failure_reason: null,
                ip_address: $data->ip_address,
                user_agent: $data->user_agent,
            ));

            return AuthOutcome::fromResult(LoginResult::SUCCESS, $user);
        }

        // 4. Record failed attempt via repository and evaluate lockout threshold
        $this->passwords->recordFailedAttempt($currentPassword);

        $this->audits->handle(new SaveLoginAuditParcel(
            user_id: $user->entity_id,
            identifier: $user->username,
            status: 'failed',
            failure_reason: 'invalid_credentials',
            ip_address: $data->ip_address,
            user_agent: $data->user_agent,
        ));

        if ($currentPassword->isLocked()) {
            return AuthOutcome::fromResult(LoginResult::ACCOUNT_LOCKED);
        }

        return AuthOutcome::fromResult(LoginResult::INVALID_CREDENTIALS);
    }

    /**
     * Backward-compatible helper method delegating cleanly to the capability execution pipeline.
     *
     * @param User $user
     * @param string $password
     * @param string|null $ipAddress
     * @param string|null $userAgent
     * @return LoginResult
     */
    public function verify(
        User $user,
        string $password,
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): LoginResult {
        $outcome = $this->handle(new VerifyPasswordParcel($user, $password, $ipAddress, $userAgent));

        return $outcome->result instanceof LoginResult ? $outcome->result : LoginResult::INVALID_CREDENTIALS;
    }

    /**
     * Handle unexpected capability execution failures.
     *
     * @param Throwable $e
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(LoginResult::INVALID_CREDENTIALS);
    }
}
