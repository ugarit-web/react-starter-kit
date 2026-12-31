<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\PersonalAccessToken\PersonalAccessTokenRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\PersonalAccessToken\Capabilities\EditPersonalAccessTokenResult;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;
use Ugarit\Artifacts\Authentication\Outcomes\PersonalAccessToken\PersonalAccessTokenOutcome;
use Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities\EditPersonalAccessTokenParcel;

/**
 * Loads a PersonalAccessToken for its edit form.
 */
#[Authorize('update', PersonalAccessToken::class)]
class EditPersonalAccessTokenCapability extends Capability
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
     * @param  EditPersonalAccessTokenParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(EditPersonalAccessTokenParcel $data): Outcome
    {
        $personalAccessToken = $data->getModel() ?? $this->personalAccessTokens->find($data->id);

        if (! $personalAccessToken) {
            return PersonalAccessTokenOutcome::fromResult(EditPersonalAccessTokenResult::FAILED);
        }

        return PersonalAccessTokenOutcome::fromResult(EditPersonalAccessTokenResult::SUCCESS, $personalAccessToken);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return PersonalAccessTokenOutcome::fromResult(EditPersonalAccessTokenResult::FAILED);
    }
}
