<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Http\Controllers;

use Heritage\Contracts\Auth\MustVerifyEmail;
use Heritage\Http\RedirectResponse;
use Heritage\Http\Request;
use Heritage\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Ugarit\Artifacts\Identity\Http\Requests\ProfileDeleteRequest;
use Ugarit\Artifacts\Identity\Http\Requests\ProfileUpdateRequest;

/**
 * Class ProfileController
 *
 * Execution controller handling user profile settings, updates, and account deletion.
 */
class ProfileController extends Controller
{
    /**
     * Show the user's profile settings page.
     *
     * @param  Request  $request
     * @return Response
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('panel/settings/Profile', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     *
     * @param  ProfileUpdateRequest  $request
     * @return RedirectResponse
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        /** @var \Ugarit\Artifacts\Users\Models\User $user */
        $user = $request->user();
        $validated = $request->validated();

        // 1. Update primary contact email when provided
        if (isset($validated['email'])) {
            $contact = $user->entity?->contacts()->where('is_primary', true)->first();
            if ($contact) {
                if ($contact->contact_value !== $validated['email']) {
                    $contact->contact_value = $validated['email'];
                    $contact->is_verified = false;
                    $contact->save();
                }
            }
        }

        // 2. Update primary actor display name translations when provided
        if (isset($validated['name'])) {
            $actor = $user->entity?->actors()->first();
            if (! $actor && $user->entity) {
                $actorType = \Ugarit\Artifacts\Taxonomy\Models\Type::forModel('actor')->first();
                $actor = $user->entity->actors()->create([
                    'actor_type_id' => $actorType?->id ?? 1,
                    'is_active' => true,
                ]);
            }
            if ($actor) {
                $actor->setTranslation('display_name', $validated['name'], 'en');
                $actor->setTranslation('display_name', $validated['name'], 'ar');
                $actor->save();
            }
        }

        $user->unsetRelation('entity');

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Profile updated.')]);

        return to_route('profile.edit');
    }

    /**
     * Delete the user's profile and account.
     *
     * @param  ProfileDeleteRequest  $request
     * @return RedirectResponse
     */
    public function destroy(ProfileDeleteRequest $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
