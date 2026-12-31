<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\PersonalAccessToken\PersonalAccessTokenRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\PersonalAccessToken\Capabilities\IndexPersonalAccessTokensResult;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;
use Ugarit\Artifacts\Authentication\Outcomes\PersonalAccessToken\PersonalAccessTokenOutcome;
use Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities\IndexPersonalAccessTokenParcel;

/**
 * Lists the PersonalAccessToken records matching the criteria: filtered, searched and sorted, as one page or all.
 */
#[Authorize('viewAny', PersonalAccessToken::class)]
class IndexPersonalAccessTokensCapability extends Capability
{
    /**
     * @param  PersonalAccessTokenRepositoryInterface  $personalAccessTokens  Data access for this capability.
     */
    public function __construct(protected PersonalAccessTokenRepositoryInterface $personalAccessTokens)
    {
        // Resolved by the container and promoted to $this->personalAccessTokens.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  IndexPersonalAccessTokenParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?IndexPersonalAccessTokenParcel $data = null): Outcome
    {
        return PersonalAccessTokenOutcome::fromResult(IndexPersonalAccessTokensResult::SUCCESS, $this->personalAccessTokens->browse($data ?? new IndexPersonalAccessTokenParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return PersonalAccessTokenOutcome::fromResult(IndexPersonalAccessTokensResult::FAILED);
    }
}
