<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Capabilities\Contact;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Contacts\Enums\Contact\Capabilities\CreateContactResult;
use Ugarit\Artifacts\Contacts\Models\Contact;
use Ugarit\Artifacts\Contacts\Outcomes\Contact\ContactOutcome;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\CreateContactParcel;

/**
 * Prepares the Contact creation form (no persistence).
 */
#[Authorize('create', Contact::class)]
class CreateContactCapability extends Capability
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
     * @param  CreateContactParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateContactParcel $data = null): Outcome
    {
        return ContactOutcome::fromResult(CreateContactResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ContactOutcome::fromResult(CreateContactResult::FAILED);
    }
}
