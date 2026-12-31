<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class RecordLoginAuditCapability
 *
 * Execution capability responsible for recording immutable security and authentication audit logs
 * strictly through the LoginAudit repository contract.
 */
class RecordLoginAuditCapability extends Capability
{
    /**
     * Initialize the capability with the login audit repository contract.
     *
     * @param LoginAuditRepositoryInterface $loginAudits Data persistence repository contract.
     */
    public function __construct(
        protected LoginAuditRepositoryInterface $loginAudits,
    ) {}

    /**
     * Execute the capability business logic via typed parcel and repository layer.
     *
     * @param SaveLoginAuditParcel $data Typed parcel transporting audit log attributes.
     * @return Outcome Result envelope carrying the persisted LoginAudit record.
     */
    protected function perform(SaveLoginAuditParcel $data): Outcome
    {
        $saved = $this->loginAudits->save($data);

        return Outcome::success($saved);
    }

    /**
     * Backward-compatible helper method delegating cleanly to the capability execution pipeline.
     *
     * @param User|null $user
     * @param string $identifier
     * @param string $status
     * @param string|null $failureReason
     * @param string|null $ipAddress
     * @param string|null $userAgent
     * @return LoginAudit
     */
    public function record(
        ?User $user,
        string $identifier,
        string $status,
        ?string $failureReason = null,
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): LoginAudit {
        $parcel = new SaveLoginAuditParcel(
            user_id: $user?->entity_id,
            identifier: $identifier,
            status: $status,
            failure_reason: $failureReason,
            ip_address: $ipAddress ?? '127.0.0.1',
            user_agent: $userAgent ?? 'Unknown',
        );

        $outcome = $this->handle($parcel);

        /** @var LoginAudit $saved */
        $saved = $outcome->data;

        return $saved;
    }

    /**
     * Handle unexpected capability execution failures.
     *
     * @param Throwable $e
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return Outcome::failure();
    }
}
