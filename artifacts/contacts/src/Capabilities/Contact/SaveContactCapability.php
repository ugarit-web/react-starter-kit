<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Capabilities\Contact;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Contacts\Contracts\Repositories\Contact\ContactRepositoryInterface;
use Ugarit\Artifacts\Contacts\Enums\Contact\Capabilities\SaveContactResult;
use Ugarit\Artifacts\Contacts\Models\Contact;
use Ugarit\Artifacts\Contacts\Outcomes\Contact\ContactOutcome;
use Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities\SaveContactParcel;

/**
 * Creates a Contact, or updates the attached one.
 */
#[Authorize('save', Contact::class)]
class SaveContactCapability extends Capability
{
    /**
     * @param  ContactRepositoryInterface  $contacts  Data access for this capability.
     */
    public function __construct(protected ContactRepositoryInterface $contacts)
    {
        // Resolved by the container and promoted to $this->contacts.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  SaveContactParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(SaveContactParcel $data): Outcome
    {
        return ContactOutcome::fromResult(SaveContactResult::SUCCESS, $this->contacts->save($data));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ContactOutcome::fromResult(SaveContactResult::FAILED);
    }
}
