<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\LoginAudit;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\LoginAudit\Capabilities\ShowLoginAuditResult;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Outcomes\LoginAudit\LoginAuditOutcome;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\ShowLoginAuditParcel;

/**
 * Loads a LoginAudit for display.
 */
#[Authorize('view', LoginAudit::class)]
class ShowLoginAuditCapability extends Capability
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
     * @param  ShowLoginAuditParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(ShowLoginAuditParcel $data): Outcome
    {
        $loginAudit = $data->getModel() ?? $this->loginAudits->find($data->id);

        if (! $loginAudit) {
            return LoginAuditOutcome::fromResult(ShowLoginAuditResult::FAILED);
        }

        return LoginAuditOutcome::fromResult(ShowLoginAuditResult::SUCCESS, $loginAudit);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LoginAuditOutcome::fromResult(ShowLoginAuditResult::FAILED);
    }
}
