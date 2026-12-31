<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Credential;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Credential\CredentialRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\Credential\Capabilities\EditCredentialResult;
use Ugarit\Artifacts\Authentication\Models\Credential;
use Ugarit\Artifacts\Authentication\Outcomes\Credential\CredentialOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\EditCredentialParcel;

/**
 * Loads a Credential for its edit form.
 */
#[Authorize('update', Credential::class)]
class EditCredentialCapability extends Capability
{
    /**
     * @param  CredentialRepositoryInterface  $credentials  Data access for this capability.
     */
    public function __construct(protected CredentialRepositoryInterface $credentials)
    {
        // Resolved by the container and promoted to $this->credentials.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  EditCredentialParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(EditCredentialParcel $data): Outcome
    {
        $credential = $data->getModel() ?? $this->credentials->find($data->id);

        if (! $credential) {
            return CredentialOutcome::fromResult(EditCredentialResult::FAILED);
        }

        return CredentialOutcome::fromResult(EditCredentialResult::SUCCESS, $credential);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return CredentialOutcome::fromResult(EditCredentialResult::FAILED);
    }
}
