<?php

declare(strict_types=1);

namespace Apps\Auth\Http\Controllers;

use Heritage\Http\RedirectResponse;
use Heritage\Http\Request;
use Heritage\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Authentication\Features\Auth\ForgotPasswordFeature;
use Ugarit\Artifacts\Authentication\Parcels\Auth\ForgotPasswordParcel;

/**
 * Thin controller handling native password reset token requests via ForgotPasswordFeature.
 */
class ForgotPasswordController
{
    /**
     * Render the forgot password page.
     *
     * @param  Request  $request
     * @return Response
     */
    public function create(Request $request): Response
    {
        return Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Issue a password reset token for the submitted email or username identifier.
     *
     * @param  Request  $request
     * @param  ForgotPasswordFeature  $forgotPassword
     * @return RedirectResponse
     *
     * @throws ValidationException
     */
    public function store(Request $request, ForgotPasswordFeature $forgotPassword): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
        ]);

        $forgotPassword->request(new ForgotPasswordParcel(
            identifier: (string) $validated['email'],
            ip_address: $request->ip(),
            user_agent: $request->userAgent(),
        ));

        return back()->with('status', trans('passwords.sent'));
    }
}
