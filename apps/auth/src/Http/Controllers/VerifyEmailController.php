<?php

declare(strict_types=1);

namespace Apps\Auth\Http\Controllers;

use Heritage\Auth\Events\Verified;
use Heritage\Http\RedirectResponse;
use Heritage\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Thin controller handling contact-backed email verification natively without Fortify.
 */
class VerifyEmailController
{
    /**
     * Render the email verification notice page or redirect verified users to the dashboard.
     *
     * @param  Request  $request
     * @return Response|RedirectResponse
     */
    public function notice(Request $request): Response|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return Inertia::render('auth/VerifyEmail', [
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Verify the user's primary contact email address from a signed verification link.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function verify(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }

    /**
     * Resend the email verification notification to the user's primary contact email.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function send(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
