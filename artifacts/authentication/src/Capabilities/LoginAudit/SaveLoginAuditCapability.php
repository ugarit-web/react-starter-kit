<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\LoginAudit;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\LoginAudit\Capabilities\SaveLoginAuditResult;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Outcomes\LoginAudit\LoginAuditOutcome;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;

/**
 * Creates a LoginAudit, or updates the attached one.
 */
#[Authorize('save', LoginAudit::class)]
class SaveLoginAuditCapability extends Capability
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
     * @param  SaveLoginAuditParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(SaveLoginAuditParcel $data): Outcome
    {
        return LoginAuditOutcome::fromResult(SaveLoginAuditResult::SUCCESS, $this->loginAudits->save($data));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LoginAuditOutcome::fromResult(SaveLoginAuditResult::FAILED);
    }
}
