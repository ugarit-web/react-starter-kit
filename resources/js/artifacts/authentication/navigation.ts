import { show as summary } from '@/routes/authentication/artifact';
import type { NavItem } from '@/types';
import { LayoutDashboard } from 'lucide-react';

export type AuthenticationNavItem = NavItem & { ignoreNested?: boolean };

/**
 * Entities belonging to the Authentication artifact in sidebar order.
 */
export const authenticationEntities = (): AuthenticationNavItem[] => [];

/**
 * Full navigation items of the Authentication artifact (summary interface, then entities).
 */
export const authenticationNavItems = (): AuthenticationNavItem[] => [
    {
        title: 'Summary',
        href: summary().url,
        icon: LayoutDashboard,
        ignoreNested: true,
    },
    ...authenticationEntities(),
];
