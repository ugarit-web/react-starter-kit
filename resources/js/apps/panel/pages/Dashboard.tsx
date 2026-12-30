import { Head } from '@inertiajs/react';
import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import { useLayoutBreadcrumbs } from '@/hooks/use-layout-breadcrumbs';
import { useLocale } from '@/hooks/use-locale';
import { dashboard } from '@/routes';

/**
 * Exact React counterpart of Vue's `apps/panel/pages/Dashboard.vue`.
 */
export default function Dashboard() {
    const { t } = useLocale();
    const title = t('pages.dashboard');

    useLayoutBreadcrumbs([
        {
            title,
            href: dashboard().url,
        },
    ]);

    return (
        <>
            <Head title={title} />

            <div className="flex flex-col gap-4 overflow-x-auto">
                <div className="grid auto-rows-min gap-4 md:grid-cols-3">
                    <div className="rounded-card bg-card border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="rounded-card bg-card border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="rounded-card bg-card border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                </div>
                <div className="rounded-card bg-card border-sidebar-border/70 dark:border-sidebar-border relative min-h-[100vh] flex-1 border md:min-h-min">
                    <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                </div>
            </div>
        </>
    );
}
