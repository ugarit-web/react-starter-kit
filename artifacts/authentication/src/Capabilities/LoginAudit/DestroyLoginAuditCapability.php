<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\LoginAudit;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\LoginAudit\Capabilities\DestroyLoginAuditResult;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Outcomes\LoginAudit\LoginAuditOutcome;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\DestroyLoginAuditParcel;

/**
 * Deletes a LoginAudit (permanently with `force`).
 */
#[Authorize('delete', LoginAudit::class)]
class DestroyLoginAuditCapability extends Capability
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
     * @param  DestroyLoginAuditParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(DestroyLoginAuditParcel $data): Outcome
    {
        return $this->loginAudits->destroy($data)
            ? LoginAuditOutcome::fromResult(DestroyLoginAuditResult::SUCCESS, $data->getModel())
            : LoginAuditOutcome::fromResult(DestroyLoginAuditResult::FAILED);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return LoginAuditOutcome::fromResult(DestroyLoginAuditResult::FAILED);
    }
}
