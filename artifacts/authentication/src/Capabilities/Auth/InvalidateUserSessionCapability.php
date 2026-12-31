<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Http\Request;
use Heritage\Outcomes\Outcome;
use Heritage\Support\Facades\Auth;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Parcels\Auth\LogoutParcel;
use Ugarit\Artifacts\Authentication\Parcels\LoginAudit\Capabilities\SaveLoginAuditParcel;

/**
 * Class InvalidateUserSessionCapability
 *
 * Execution capability responsible for logging audit history and securely invalidating
 * user session and rotating CSRF tokens upon logout.
 */
class InvalidateUserSessionCapability extends Capability
{
    /**
     * Initialize the capability with the login audit repository contract.
     *
     * @param LoginAuditRepositoryInterface $audits Data persistence repository contract.
     */
    public function __construct(
        protected LoginAuditRepositoryInterface $audits,
    ) {}

    /**
     * Execute the capability business logic via typed parcel and repository layer.
     *
     * @param LogoutParcel $data Typed parcel transporting user and session context.
     * @return Outcome Result envelope.
     */
    protected function perform(LogoutParcel $data): Outcome
    {
        $user = $data->user;

        // 1. Record logout security audit trail strictly through repository
        if ($user) {
            $this->audits->save(new SaveLoginAuditParcel(
                user_id: $user->entity_id,
                identifier: $user->username,
                status: 'success',
                failure_reason: 'user_logged_out',
                ip_address: $data->ip_address,
                user_agent: $data->user_agent,
            ));
        }

        // 2. Terminate authenticated session
        Auth::guard('web')->logout();

        // 3. Invalidate session storage and regenerate CSRF protection token
        $request = $data->request ?? request();

        if ($request && method_exists($request, 'hasSession') && $request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return Outcome::success();
    }

    /**
     * Backward-compatible helper method delegating cleanly to the capability execution pipeline.
     *
     * @param Request $request
     * @return void
     */
    public function invalidate(Request $request): void
    {
        $this->handle(LogoutParcel::fromRequest($request));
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

