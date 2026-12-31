<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Password;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Enums\Password\Capabilities\CreatePasswordResult;
use Ugarit\Artifacts\Authentication\Models\Password;
use Ugarit\Artifacts\Authentication\Outcomes\Password\PasswordOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities\CreatePasswordParcel;

/**
 * Prepares the Password creation form (no persistence).
 */
#[Authorize('create', Password::class)]
class CreatePasswordCapability extends Capability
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
     * @param  CreatePasswordParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreatePasswordParcel $data = null): Outcome
    {
        return PasswordOutcome::fromResult(CreatePasswordResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return PasswordOutcome::fromResult(CreatePasswordResult::FAILED);
    }
}
