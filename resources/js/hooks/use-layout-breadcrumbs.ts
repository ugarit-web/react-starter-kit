import { setLayoutProps } from '@inertiajs/react';
import { useEffect, useMemo } from 'react';
import type { BreadcrumbItem } from '@/types';

/**
 * Publish a page's breadcrumb trail to the panel layout.
 *
 * Artifact layouts receive the trail as a prop and never sit in the Inertia
 * layout tree, so the header never sees it directly. This writes the trail
 * into Inertia's shared layout props rendered by PanelLayout, keying updates
 * on a serialized signature to prevent re-render loops when arrays are recreated.
 *
 * @param breadcrumbs Optional breadcrumb trail to publish.
 */
export function useLayoutBreadcrumbs(breadcrumbs?: BreadcrumbItem[]): void {
    const normalized = useMemo(
        () =>
            (breadcrumbs ?? []).map((item) => ({
                title: item.title,
                href: item.href,
            })),
        [breadcrumbs],
    );

    const signature = useMemo(() => JSON.stringify(normalized), [normalized]);

    useEffect(() => {
        setLayoutProps({
            breadcrumbs: JSON.parse(signature) as BreadcrumbItem[],
        });
    }, [signature]);
}
