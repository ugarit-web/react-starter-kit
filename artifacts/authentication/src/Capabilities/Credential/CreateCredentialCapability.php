<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Credential;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Enums\Credential\Capabilities\CreateCredentialResult;
use Ugarit\Artifacts\Authentication\Models\Credential;
use Ugarit\Artifacts\Authentication\Outcomes\Credential\CredentialOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities\CreateCredentialParcel;

/**
 * Prepares the Credential creation form (no persistence).
 */
#[Authorize('create', Credential::class)]
class CreateCredentialCapability extends Capability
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
     * @param  CreateCredentialParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateCredentialParcel $data = null): Outcome
    {
        return CredentialOutcome::fromResult(CreateCredentialResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return CredentialOutcome::fromResult(CreateCredentialResult::FAILED);
    }
}
