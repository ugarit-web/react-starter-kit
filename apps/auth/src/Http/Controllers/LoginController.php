<?php

declare(strict_types=1);

namespace Apps\Auth\Http\Controllers;

use Heritage\Http\RedirectResponse;
use Heritage\Http\Request;
use Heritage\Support\Facades\Auth;
use Heritage\Support\Facades\RateLimiter;
use Heritage\Support\Str;
use Heritage\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Authentication\Features\Auth\LoginFeature;
use Ugarit\Artifacts\Authentication\Parcels\Auth\LoginParcel;

/**
 * Thin controller handling native Ugarit session authentication without Fortify.
 */
class LoginController
{
    /**
     * Render the login page.
     *
     * @param  Request  $request
     * @return Response
     */
    public function create(Request $request): Response
    {
        return Inertia::render('auth/Login', [
            'canResetPassword' => true,
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Authenticate an incoming login request through LoginFeature and establish a session.
     *
     * @param  Request  $request
     * @param  LoginFeature  $login
     * @return RedirectResponse
     *
     * @throws ValidationException
     */
    public function store(Request $request, LoginFeature $login): RedirectResponse
    {
        $identifier = (string) ($request->input('identifier') ?? $request->input('email') ?? '');
        $throttleKey = Str::transliterate(Str::lower($identifier).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => [trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => (int) ceil($seconds / 60),
                ])],
            ]);
        }

        $validated = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        try {
            $user = $login->authenticate(new LoginParcel(
                identifier: (string) $validated['email'],
                password: (string) $validated['password'],
                remember: (bool) ($validated['remember'] ?? false),
                ip_address: $request->ip(),
                user_agent: $request->userAgent(),
            ));
        } catch (ValidationException $e) {
            RateLimiter::hit($throttleKey);
            throw $e;
        }

        RateLimiter::clear($throttleKey);

        Auth::guard('web')->login($user, (bool) ($validated['remember'] ?? false));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
