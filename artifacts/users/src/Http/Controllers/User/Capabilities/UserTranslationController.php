<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Http\Controllers\User\Capabilities;

use Heritage\Http\RedirectResponse;
use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserTranslationRepositoryInterface;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Manages localized personal identity translations (name, bio) for User records.
 *
 * Strictly delegates all persistence to UserTranslationRepositoryInterface to
 * respect the Ugarit Repository Architecture.
 */
class UserTranslationController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  UserTranslationRepositoryInterface  $translations  Repository managing user translation rows.
     */
    public function __construct(
        protected UserTranslationRepositoryInterface $translations,
    ) {
    }

    /**
     * Save (create or update) a user's translation for the submitted locale.
     *
     * @param  Request  $request  Incoming validated request containing locale_id, name, and optional bio.
     * @param  User  $user  The target user resolved via route-model binding.
     * @return RedirectResponse
     */
    public function store(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'locale_id' => ['required', 'integer', 'exists:locales,id'],
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        // Persist the translation row through the repository contract
        $this->translations->upsertForLocale(
            (int) $user->entity_id,
            (int) $validated['locale_id'],
            [
                'name' => $validated['name'],
                'bio' => $validated['bio'] ?? null,
            ],
        );

        return back();
    }

    /**
     * Delete a user's translation row for the given locale.
     *
     * @param  User  $user  The target user resolved via route-model binding.
     * @param  int  $localeId  The locale identifier whose translation should be removed.
     * @return RedirectResponse
     */
    public function destroy(User $user, int $localeId): RedirectResponse
    {
        $this->translations->deleteForLocale((int) $user->entity_id, $localeId);

        return back();
    }
}
