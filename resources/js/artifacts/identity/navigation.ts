import { show as summary } from '@/routes/identity/artifact';
import type { NavItem } from '@/types';
import { LayoutDashboard, Box } from 'lucide-react';
import { index as entities } from '@/routes/entity';
import { index as actors } from '@/routes/actor';

export type IdentityNavItem = NavItem & { ignoreNested?: boolean };

/**
 * Entities belonging to the Identity artifact in sidebar order.
 */
export const identityEntities = (): IdentityNavItem[] => [
    {
        title: 'Entities',
        href: entities().url,
        icon: Box,
    },
    {
        title: 'Actors',
        href: actors().url,
        icon: Box,
    },
];

/**
 * Full navigation items of the Identity artifact (summary interface, then entities).
 */
export const identityNavItems = (): IdentityNavItem[] => [
    {
        title: 'Summary',
        href: summary().url,
        icon: LayoutDashboard,
        ignoreNested: true,
    },
    ...identityEntities(),
];
