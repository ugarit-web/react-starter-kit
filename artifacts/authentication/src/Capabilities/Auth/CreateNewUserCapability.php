<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Support\Facades\Validator;
use Heritage\Validation\ValidationException;
use Throwable;
use Ugarit\Artifacts\Authentication\Enums\Auth\RegisterResult;
use Ugarit\Artifacts\Authentication\Features\Auth\RegisterFeature;
use Ugarit\Artifacts\Authentication\Http\Requests\Auth\Features\RegisterRequest;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\RegisterParcel;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserRepositoryInterface;
use Ugarit\Artifacts\Users\Models\User;
use Ugarit\Fortify\Contracts\CreatesNewUsers;

/**
 * Class CreateNewUserCapability
 *
 * Execution capability bridging external registration contracts (such as Fortify's CreatesNewUsers)
 * to the internal Ugarit Flow architecture. Validates inputs via RegisterRequest rules, enforces
 * uniqueness across contacts and users repositories, and dispatches the pure RegisterFeature.
 */
class CreateNewUserCapability extends Capability implements CreatesNewUsers
{
    /**
     * Initialize the capability with required repository contracts and the orchestrating feature.
     *
     * @param UserRepositoryInterface $users Repository for username verification.
     * @param RegisterFeature $registerFeature Pure ADA workflow orchestrator for registration.
     */
    public function __construct(
        protected UserRepositoryInterface $users,
        protected RegisterFeature $registerFeature,
    ) {}

    /**
     * Validate raw input and create a newly registered entity user (Fortify Contract implementation).
     *
     * @param array<string, mixed> $input Raw incoming registration attributes.
     * @return User The newly created user model instance.
     *
     * @throws ValidationException When input validation or uniqueness constraints fail.
     */
    public function create(array $input): User
    {
        // 1. Validate input format and email uniqueness declaratively using RegisterRequest rules
        $validated = Validator::validate($input, (new RegisterRequest)->rules());

        // 2. Assemble typed parcel from input
        $parcel = RegisterParcel::fromArray($validated);

        // 3. Ensure username uniqueness in users repository
        if ($this->users->existsByUsername($parcel->username)) {
            $parcel->username .= '_' . mt_rand(100, 999);
        }

        // 4. Execute the transactional registration Flow feature
        $outcome = $this->registerFeature->handle($parcel);

        // 5. Verify flow outcome and unwrap the resulting user model
        if (! $outcome->success || ! $outcome->data instanceof User) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }

        return $outcome->data;
    }

    /**
     * Execute the capability business logic when called directly via the execution pipeline.
     *
     * @param RegisterParcel|null $data Input registration parcel.
     * @return Outcome
     */
    protected function perform(?RegisterParcel $data = null): Outcome
    {
        if ($data === null) {
            return AuthOutcome::fromResult(RegisterResult::FAILED);
        }

        return $this->registerFeature->handle($data);
    }

    /**
     * Build the failure outcome when perform() throws an unexpected exception.
     *
     * @param Throwable $e
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(RegisterResult::FAILED);
    }
}
