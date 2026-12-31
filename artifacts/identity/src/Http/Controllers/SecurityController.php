<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Http\Controllers;

use Heritage\Http\RedirectResponse;
use Heritage\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Password\PasswordRepositoryInterface;
use Ugarit\Artifacts\Identity\Http\Requests\PasswordUpdateRequest;
use Ugarit\Artifacts\Authentication\Http\Requests\TwoFactorAuthenticationRequest;
use Ugarit\Fortify\Features;

/**
 * Class SecurityController
 *
 * Execution controller handling password management, passkeys, and two-factor authentication.
 */
class SecurityController extends Controller
{
    /**
     * Initialize the controller with password repository contract.
     *
     * @param PasswordRepositoryInterface $passwords Data persistence contract for passwords.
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
        $props = [
            'canManageTwoFactor' => Features::canManageTwoFactorAuthentication(),
            'canManagePasskeys' => Features::canManagePasskeys(),
            'passkeys' => Features::canManagePasskeys()
                ? $request->user()
                    ->passkeys()
                    ->select(['id', 'name', 'credential', 'created_at', 'last_used_at'])
                    ->latest()
                    ->get()
                    ->map(fn ($passkey) => [
                        'id' => $passkey->id,
                        'name' => $passkey->name,
                        'authenticator' => $passkey->authenticator,
                        'created_at_diff' => $passkey->created_at->diffForHumans(),
                        'last_used_at_diff' => $passkey->last_used_at?->diffForHumans(),
                    ])
                    ->values()
                    ->all()
                : [],
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ];

        if (Features::canManageTwoFactorAuthentication()) {
            $request->ensureStateIsValid();

            $props['twoFactorEnabled'] = $request->user()->hasEnabledTwoFactorAuthentication();
            $props['requiresConfirmation'] = Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm');
        }

        return Inertia::render('panel/settings/Security', $props);
    }

    /**
     * Update the user's password.
     *
     * @param  PasswordUpdateRequest  $request
     * @return RedirectResponse
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Update password through repository layer
        $this->passwords->setPassword($user, (string) $request->password);
        $user->unsetRelation('currentPassword');
        $user->unsetRelation('passwords');

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Password updated.')]);

        return back();
    }
}
