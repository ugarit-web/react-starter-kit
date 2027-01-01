<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Controllers\Settings;

use Apps\Panel\Http\Controllers\Controller;
use Apps\Panel\Http\Requests\Settings\PasswordUpdateRequest;
use Apps\Panel\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use Heritage\Http\RedirectResponse;
use Heritage\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\UpdateUserPasswordCapability;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class SecurityController
 *
 * Handles native password updates and security settings state inside
 * the panel settings surface (`apps/panel`) without Fortify.
 */
class SecurityController extends Controller
{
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
     * Update the authenticated user's password via the centralized password manager.
     *
     * @param  PasswordUpdateRequest  $request
     * @param  UpdateUserPasswordCapability  $updater
     * @return RedirectResponse
     */
    public function update(PasswordUpdateRequest $request, UpdateUserPasswordCapability $updater): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $updater->update($user, [
            'current_password' => (string) $request->input('current_password'),
            'password' => (string) $request->input('password'),
            'password_confirmation' => (string) $request->input('password_confirmation'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Password updated.')]);

        return back();
    }
}
