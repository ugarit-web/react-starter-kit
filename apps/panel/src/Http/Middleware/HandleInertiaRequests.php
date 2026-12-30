<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Middleware;

use Heritage\Http\Request;
use Heritage\Support\Facades\Route;
use Inertia\Middleware;

/**
 * Class HandleInertiaRequests
 *
 * Shares global application props (name, authenticated user, active locale metadata,
 * installed routable artifacts, flash messages, and sidebar state) across all Inertia responses.
 */
class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default with Inertia pages.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        // Share active locale and available locales from the L10n artifact when installed.
        $localeProps = class_exists(\Ugarit\Artifacts\L10n\Helpers\LocaleHelper::class)
            ? \Ugarit\Artifacts\L10n\Helpers\LocaleHelper::inertiaProps($request)
            : ['locales' => [], 'locale' => null];

        // Expose only enabled artifacts that actually have a registered summary route so the sidebar has zero dead links.
        $availableArtifacts = collect(array_keys(array_filter((array) config('artifacts.artifacts', []))))
            ->filter(static fn (string $slug): bool => Route::has("{$slug}.artifact.show"))
            ->values()
            ->all();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'version' => app()->version(),
            'auth' => [
                'user' => $request->user(),
            ],
            ...$localeProps,
            'availableArtifacts' => $availableArtifacts,
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'flash' => [
                'toast' => $request->session()->get('toast'),
            ],
        ];
    }
}
