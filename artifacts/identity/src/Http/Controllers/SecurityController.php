<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Http\Controllers;

use Heritage\Http\RedirectResponse;
use Heritage\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Password\PasswordRepositoryInterface;
use Ugarit\Artifacts\Authentication\Http\Requests\TwoFactorAuthenticationRequest;
use Ugarit\Artifacts\Identity\Http\Requests\PasswordUpdateRequest;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class SecurityController
 *
 * Native controller handling centralized password management and security settings
 * without relying on Fortify.
 */
class SecurityController extends Controller
{
    /**
     * Initialize the controller with password repository contract.
     *
     * @param  PasswordRepositoryInterface  $passwords  Data persistence contract for passwords.
     */
    public function __construct(
        protected PasswordRepositoryInterface $passwords,
    ) {}

    /**
     * Show the user's security settings page.
     *
     * @param  TwoFactorAuthenticationRequest  $request
     * @return Response
     */
    public function edit(TwoFactorAuthenticationRequest $request): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        return Inertia::render('panel/settings/Security', [
            'canManageTwoFactor' => false,
            'canManagePasskeys' => false,
            'passkeys' => [],
            'twoFactorEnabled' => $user !== null && $user->two_factor_confirmed_at !== null,
            'requiresConfirmation' => true,
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]);
    }

    /**
     * Update the authenticated user's password via the centralized password repository.
     *
     * @param  PasswordUpdateRequest  $request
     * @return RedirectResponse
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        // Update password through the repository layer and clear cached relations.
        $this->passwords->setPassword($user, (string) $request->password);
        $user->unsetRelation('currentPassword');
        $user->unsetRelation('passwords');

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Password updated.')]);

        return back();
    }
}
