<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\LoginAudit;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Enums\LoginAudit\Capabilities\CreateLoginAuditResult;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Outcomes\LoginAudit\LoginAuditOutcome;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\CreateLoginAuditParcel;

/**
 * Prepares the LoginAudit creation form (no persistence).
 */
#[Authorize('create', LoginAudit::class)]
class CreateLoginAuditCapability extends Capability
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
     * @param  CreateLoginAuditParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateLoginAuditParcel $data = null): Outcome
    {
        return LoginAuditOutcome::fromResult(CreateLoginAuditResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LoginAuditOutcome::fromResult(CreateLoginAuditResult::FAILED);
    }
}
