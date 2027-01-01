<?php

declare(strict_types=1);

namespace Apps\Auth\Http\Controllers;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\CreateRegistrationCapability;
use Ugarit\Artifacts\Authentication\Features\Auth\RegisterFeature;
use Ugarit\Artifacts\Authentication\Http\Requests\Auth\Features\RegisterRequest;
use Ugarit\Artifacts\Authentication\Parcels\Auth\RegisterParcel;

/**
 * Pure Ugarit controller delegating all registration actions to the official
 * Controller responder pipeline (`page` and `toRoute`).
 */
class RegisterController extends Controller
{
    /**
     * Render the registration page using the official page responder.
     *
     * @return mixed
     */
    public function create(): mixed
    {
        return $this->page(CreateRegistrationCapability::class, null, 'auth/Register');
    }

    /**
     * Register a new user account and redirect to the dashboard via the responder pipeline.
     *
     * @param  RegisterRequest  $request  Validated registration FormRequest.
     * @return mixed
     */
    public function store(RegisterRequest $request): mixed
    {
        return $this->toRoute(
            RegisterFeature::class,
            RegisterParcel::fromArray([
                ...$request->validated(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]),
            'dashboard',
        );
    }
}
