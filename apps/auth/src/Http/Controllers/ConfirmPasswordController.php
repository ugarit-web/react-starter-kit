<?php

declare(strict_types=1);

namespace Apps\Auth\Http\Controllers;

use Heritage\Http\RedirectResponse;
use Heritage\Http\Request;
use Heritage\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Authentication\Features\Auth\ConfirmPasswordFeature;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Thin controller handling sensitive password confirmation checkpoints via ConfirmPasswordFeature.
 */
class ConfirmPasswordController
{
    /**
     * Render the password confirmation page.
     *
     * @return Response
     */
    public function create(): Response
    {
        return Inertia::render('auth/ConfirmPassword');
    }

    /**
     * Verify the authenticated user's password and stamp the session confirmation timestamp.
     *
     * @param  Request  $request
     * @param  ConfirmPasswordFeature  $confirmPassword
     * @return RedirectResponse
     *
     * @throws ValidationException
     */
    public function store(Request $request, ConfirmPasswordFeature $confirmPassword): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        /** @var User $user */
        $user = $request->user();

        $confirmPassword->confirm($user, (string) $validated['password'], $request);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
