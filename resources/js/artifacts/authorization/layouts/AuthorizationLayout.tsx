import type { ReactNode } from 'react';
import { useLayoutBreadcrumbs } from '@/hooks/use-layout-breadcrumbs';
import type { BreadcrumbItem } from '@/types';

/**
 * Authorization artifact layout. Its interfaces and entities are listed in the panel sidebar.
 */
interface AuthorizationLayoutProps {
    breadcrumbs?: BreadcrumbItem[];
    children: ReactNode;
}

export function AuthorizationLayout({ breadcrumbs, children }: AuthorizationLayoutProps) {
    useLayoutBreadcrumbs(breadcrumbs);

    return (
        <div className="min-h-0 min-w-0 flex-1 space-y-4 overflow-x-hidden">
            {children}
        </div>
    );
}

export default AuthorizationLayout;
