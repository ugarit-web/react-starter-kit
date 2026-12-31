import type { ReactNode } from 'react';
import { useLayoutBreadcrumbs } from '@/hooks/use-layout-breadcrumbs';
import type { BreadcrumbItem } from '@/types';

/**
 * Company artifact layout. Its interfaces and entities are listed in the panel sidebar.
 */
interface CompanyLayoutProps {
    breadcrumbs?: BreadcrumbItem[];
    children: ReactNode;
}

export function CompanyLayout({ breadcrumbs, children }: CompanyLayoutProps) {
    useLayoutBreadcrumbs(breadcrumbs);

    return (
        <div className="min-h-0 min-w-0 flex-1 space-y-4 overflow-x-hidden">
            {children}
        </div>
    );
}

export default CompanyLayout;
