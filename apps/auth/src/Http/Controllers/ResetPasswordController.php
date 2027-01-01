<?php

declare(strict_types=1);

namespace Apps\Auth\Http\Controllers;

use Heritage\Http\RedirectResponse;
use Heritage\Http\Request;
use Heritage\Validation\Rules\Password;
use Heritage\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\FindUserByIdentifierCapability;
use Ugarit\Artifacts\Authentication\Features\Auth\ResetPasswordFeature;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Thin controller handling native password resets via ResetPasswordFeature.
 */
class ResetPasswordController
{
    /**
     * Render the password reset page.
     *
     * @param  Request  $request
     * @param  string  $token
     * @return Response
     */
    public function create(Request $request, string $token): Response
    {
        return Inertia::render('auth/ResetPassword', [
            'email' => $request->query('email'),
            'token' => $token,
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]);
    }

    /**
     * Validate and apply a new centralized password using ResetPasswordFeature.
     *
     * @param  Request  $request
     * @param  FindUserByIdentifierCapability  $finder
     * @param  ResetPasswordFeature  $resetPassword
     * @return RedirectResponse
     *
     * @throws ValidationException
     */
    public function store(
        Request $request,
        FindUserByIdentifierCapability $finder,
        ResetPasswordFeature $resetPassword,
    ): RedirectResponse {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        $user = $finder->find((string) $validated['email']);

        if (! $user instanceof User) {
            throw ValidationException::withMessages([
                'email' => [trans('passwords.user')],
            ]);
        }

        $resetPassword->reset($user, [
            'token' => (string) $validated['token'],
            'password' => (string) $validated['password'],
            'password_confirmation' => (string) ($request->input('password_confirmation') ?? ''),
        ]);

        return redirect()->route('login')->with('status', trans('passwords.reset'));
    }
}
