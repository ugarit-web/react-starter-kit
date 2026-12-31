<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\LoginAudit;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\LoginAudit\Capabilities\IndexLoginAuditsResult;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Outcomes\LoginAudit\LoginAuditOutcome;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\IndexLoginAuditParcel;

/**
 * Lists the LoginAudit records matching the criteria: filtered, searched and sorted, as one page or all.
 */
#[Authorize('viewAny', LoginAudit::class)]
class IndexLoginAuditsCapability extends Capability
{
    /**
     * @param  LoginAuditRepositoryInterface  $loginAudits  Data access for this capability.
     */
    public function __construct(protected LoginAuditRepositoryInterface $loginAudits)
    {
        // Resolved by the container and promoted to $this->loginAudits.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  IndexLoginAuditParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?IndexLoginAuditParcel $data = null): Outcome
    {
        return LoginAuditOutcome::fromResult(IndexLoginAuditsResult::SUCCESS, $this->loginAudits->browse($data ?? new IndexLoginAuditParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LoginAuditOutcome::fromResult(IndexLoginAuditsResult::FAILED);
    }
}
