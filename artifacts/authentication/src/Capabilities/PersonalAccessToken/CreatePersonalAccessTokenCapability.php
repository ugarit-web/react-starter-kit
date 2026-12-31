<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Enums\PersonalAccessToken\Capabilities\CreatePersonalAccessTokenResult;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;
use Ugarit\Artifacts\Authentication\Outcomes\PersonalAccessToken\PersonalAccessTokenOutcome;
use Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities\CreatePersonalAccessTokenParcel;

/**
 * Prepares the PersonalAccessToken creation form (no persistence).
 */
#[Authorize('create', PersonalAccessToken::class)]
class CreatePersonalAccessTokenCapability extends Capability
{
    /**
     * Inject the repository contracts this capability needs, e.g.
     * `protected BranchRepositoryInterface $branches`.
     */
    public function __construct()
    {
        // Promoted constructor parameters are resolved by the container.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  CreatePersonalAccessTokenParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreatePersonalAccessTokenParcel $data = null): Outcome
    {
        return PersonalAccessTokenOutcome::fromResult(CreatePersonalAccessTokenResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return PersonalAccessTokenOutcome::fromResult(CreatePersonalAccessTokenResult::FAILED);
    }
}
