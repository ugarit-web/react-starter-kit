<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Credential;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Credential\CredentialRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\Credential\Capabilities\IndexCredentialsResult;
use Ugarit\Artifacts\Authentication\Models\Credential;
use Ugarit\Artifacts\Authentication\Outcomes\Credential\CredentialOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\IndexCredentialParcel;

/**
 * Lists the Credential records matching the criteria: filtered, searched and sorted, as one page or all.
 */
#[Authorize('viewAny', Credential::class)]
class IndexCredentialsCapability extends Capability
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
     * @param  IndexCredentialParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?IndexCredentialParcel $data = null): Outcome
    {
        return CredentialOutcome::fromResult(IndexCredentialsResult::SUCCESS, $this->credentials->browse($data ?? new IndexCredentialParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return CredentialOutcome::fromResult(IndexCredentialsResult::FAILED);
    }
}
