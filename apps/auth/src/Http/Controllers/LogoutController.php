<?php

declare(strict_types=1);

namespace Apps\Auth\Http\Controllers;

use Heritage\Http\RedirectResponse;
use Heritage\Http\Request;
use Ugarit\Artifacts\Authentication\Features\Auth\LogoutFeature;

/**
 * Thin controller handling native Ugarit session termination via LogoutFeature.
 */
class LogoutController
{
    /**
     * Terminate the active user session and redirect to the landing page.
     *
     * @param  Request  $request
     * @param  LogoutFeature  $logout
     * @return RedirectResponse
     */
    public function destroy(Request $request, LogoutFeature $logout): RedirectResponse
    {
        $logout->logout($request);

        return redirect()->to('/');
    }
}
