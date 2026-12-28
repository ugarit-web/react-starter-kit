import { createInertiaApp } from '@inertiajs/react';
import type { ComponentType } from 'react';
import AuthLayout from '@/apps/auth/layouts/AuthLayout';
import PanelLayout from '@/apps/panel/layouts/PanelLayout';
import PanelSettingsLayout from '@/apps/panel/layouts/PanelSettingsLayout';
import WebHeaderLayout from '@/apps/web/layouts/WebHeaderLayout';
import { Toaster } from '@/components/ui/sonner';
import { TooltipProvider } from '@/components/ui/tooltip';
import { initializeEcho } from '@/echo';
import { initializeTheme } from '@/hooks/use-appearance';
import { initializeFontPreset } from '@/hooks/use-font-preset';
import { initializeFlashToast } from '@/lib/flashToast';
import { UgaritI18nProvider, type SharedLocale } from '@/lib/i18n';

const appName = import.meta.env.VITE_APP_NAME || 'Ugarit';

type PageModule = { default: ComponentType<unknown> };

/**
 * Discover pages across multi-surface apps (`apps/{web,auth,panel}`)
 * and decoupled frontend artifacts (`artifacts/{slug}/pages`).
 */
const appPages = import.meta.glob<PageModule>([
    './apps/*/pages/**/*.tsx',
    './artifacts/*/pages/**/*.tsx',
]);

/**
 * Resolve an Inertia component name into its target surface, page path, and candidate files.
 * Supports:
 * - `"web/Welcome"` -> `./apps/web/pages/Welcome.tsx`
 * - `"i18n::locale/Index"` -> `./apps/panel/pages/i18n/locale/Index.tsx` or `./artifacts/i18n/pages/locale/Index.tsx`
 *
 * @param name The Inertia page identifier.
 * @returns Location metadata and ordered file candidates.
 */
function pageLocation(name: string): {
    app: string;
    page: string;
    candidates: string[];
} {
    if (name.includes('::')) {
        const [artifact, page] = name.split('::', 2) as [string, string];

        return {
            app: 'panel',
            page,
            candidates: [
                `./apps/panel/pages/${artifact}/${page}.tsx`,
                `./artifacts/${artifact}/pages/${page}.tsx`,
            ],
        };
    }

    const [app = '', ...segments] = name.split('/');
    const page = segments.join('/');

    return {
        app,
        page,
        candidates: [`./apps/${app}/pages/${page}.tsx`],
    };
}

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: async (name) => {
        const { candidates } = pageLocation(name);
        const match = candidates.find((candidate) => candidate in appPages);

        if (!match) {
            throw new Error(
                `Inertia page not found: ${name} (checked: ${candidates.join(', ')})`,
            );
        }

        return (await appPages[match]()).default;
    },
    layout: (name) => {
        const { app, page } = pageLocation(name);

        if (app === 'web' || name === 'welcome') {
            return WebHeaderLayout;
        }

        if (app === 'auth') {
            return AuthLayout;
        }

        if (
            page.startsWith('settings/') ||
            page.startsWith('teams/') ||
            name.startsWith('settings/')
        ) {
            return [PanelLayout, PanelSettingsLayout];
        }

        return PanelLayout;
    },
    strictMode: true,
    withApp(app, context) {
        const initialLocale = (context?.page?.props?.locale ??
            null) as SharedLocale | null;

        return (
            <UgaritI18nProvider initialLocale={initialLocale}>
                <TooltipProvider delayDuration={0}>
                    {app}
                    <Toaster />
                </TooltipProvider>
            </UgaritI18nProvider>
        );
    },
    progress: {
        color: '#4B5563',
    },
});

// Initialize light / dark appearance on page load
initializeTheme();

// Apply saved font preset on page load
initializeFontPreset();

// Lazily connect Reverb WebSockets when VITE_REVERB_APP_KEY is defined
initializeEcho();

// Subscribe to Inertia flash and Reverb toast notifications
initializeFlashToast();
