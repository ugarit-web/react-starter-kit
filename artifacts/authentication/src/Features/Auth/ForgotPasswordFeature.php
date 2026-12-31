<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Features\Auth;

use Heritage\Features\Feature;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Heritage\Validation\ValidationException;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\FindUserByIdentifierCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\GeneratePasswordResetTokenCapability;
use Ugarit\Artifacts\Authentication\Enums\Auth\ResetPasswordResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\FindUserParcel;
use Ugarit\Artifacts\Authentication\Parcels\Auth\ForgotPasswordParcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class ForgotPasswordFeature
 *
 * Feature workflow orchestrating password reset requests: resolves user identity by username
 * or contact channel, verifies active account state, and generates a secure reset token via capabilities.
 */
class ForgotPasswordFeature extends Feature
{
    /**
     * Initialize the feature with required capabilities.
     *
     * @param FindUserByIdentifierCapability $finder Capability to resolve user by identifier.
     * @param GeneratePasswordResetTokenCapability $generator Capability to issue secure reset tokens.
     */
    public function __construct(
        protected FindUserByIdentifierCapability $finder,
        protected GeneratePasswordResetTokenCapability $generator,
    ) {}

    /**
     * Execute the password reset request workflow through atomic capabilities.
     *
     * @param Parcel $data Incoming forgot password parcel.
     * @return Outcome AuthOutcome carrying result status and generated token data.
     */
    protected function perform(Parcel $data): Outcome
    {
        if (! $data instanceof ForgotPasswordParcel) {
            return AuthOutcome::fromResult(ResetPasswordResult::FAILED);
        }

        // 1. Resolve user account strictly through the finder capability
        $findOutcome = $this->finder->handle(new FindUserParcel((string) $data->identifier));

        if (! $findOutcome->success || ! $findOutcome->data instanceof User) {
            return AuthOutcome::fromResult(ResetPasswordResult::USER_NOT_FOUND);
        }

        /** @var User $user */
        $user = $findOutcome->data;
        $email = $user->primaryEmail() ?? (string) $data->identifier;

        // 2. Generate and store cryptographic token hash via generator capability
        $tokenOutcome = $this->generator->handle(new ForgotPasswordParcel(
            identifier: $email,
            ip_address: $data->ip_address,
            user_agent: $data->user_agent,
        ));

        if (! $tokenOutcome->success) {
            return AuthOutcome::fromResult(ResetPasswordResult::FAILED);
        }

        return AuthOutcome::fromResult(ResetPasswordResult::SUCCESS, $tokenOutcome->data);
    }

    /**
     * Backward-compatible request helper delegating to the feature execution pipeline.
     *
     * @param ForgotPasswordParcel $parcel
     * @return string Plain reset token
     *
     * @throws ValidationException When the user cannot be resolved.
     */
    public function request(ForgotPasswordParcel $parcel): string
    {
        $outcome = $this->handle($parcel);

        if (! $outcome->success || ! isset($outcome->data['token'])) {
            throw ValidationException::withMessages([
                'email' => [trans('passwords.user')],
            ]);
        }

        return (string) $outcome->data['token'];
    }
}

