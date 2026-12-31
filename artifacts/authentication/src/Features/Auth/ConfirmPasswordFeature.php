<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Features\Auth;

use Heritage\Features\Feature;
use Heritage\Http\Request;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Heritage\Support\Facades\Auth;
use Heritage\Validation\ValidationException;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\VerifyUserPasswordCapability;
use Ugarit\Artifacts\Authentication\Enums\Auth\LoginResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\ConfirmPasswordParcel;
use Ugarit\Artifacts\Authentication\Parcels\Auth\VerifyPasswordParcel;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserRepositoryInterface;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class ConfirmPasswordFeature
 *
 * Feature workflow validating the authenticated user's current password for sensitive operational checkpoints.
 */
class ConfirmPasswordFeature extends Feature
{
    /**
     * Initialize the feature with verification capability and user repository.
     *
     * @param VerifyUserPasswordCapability $verifier Capability executing password verification against repository.
     * @param UserRepositoryInterface $users Repository for user lookups.
     */
    public function __construct(
        protected VerifyUserPasswordCapability $verifier,
        protected UserRepositoryInterface $users,
    ) {}

    /**
     * Execute the password confirmation workflow through atomic capabilities.
     *
     * @param Parcel $data Incoming confirm password parcel.
     * @return Outcome AuthOutcome carrying result status.
     */
    protected function perform(Parcel $data): Outcome
    {
        if (! $data instanceof ConfirmPasswordParcel) {
            return AuthOutcome::fromResult(LoginResult::INVALID_CREDENTIALS);
        }

        // 1. Resolve user model from parcel, repository, or authenticated context
        $user = $data->user ?? ($data->user_id ? $this->users->find($data->user_id) : Auth::user());

        if (! $user instanceof User) {
            return AuthOutcome::fromResult(LoginResult::USER_NOT_FOUND);
        }

        // 2. Delegate credential verification to capability pipeline
        return $this->verifier->handle(new VerifyPasswordParcel(
            user: $user,
            password: (string) $data->password,
            ip_address: $data->ip_address,
            user_agent: $data->user_agent,
        ));
    }

    /**
     * Backward-compatible confirmation helper delegating to the feature execution pipeline.
     *
     * @param User $user The user confirming their credentials.
     * @param string $password The plain password entered.
     * @param Request|null $request The current HTTP request context.
     * @return bool True if confirmation succeeded.
     *
     * @throws ValidationException When credentials fail verification.
     */
    public function confirm(User $user, string $password, ?Request $request = null): bool
    {
        $parcel = new ConfirmPasswordParcel(
            password: $password,
            user_id: $user->entity_id,
            user: $user,
            ip_address: $request?->ip(),
            user_agent: $request?->userAgent(),
        );

        $outcome = $this->handle($parcel);

        if (! $outcome->success) {
            throw ValidationException::withMessages([
                'password' => [trans('auth.password')],
            ]);
        }

        if ($request && $request->hasSession()) {
            $request->session()->put('auth.password_confirmed_at', time());
        }

        return true;
    }
}

