import { show as summary } from '@/routes/registry/artifact';
import type { NavItem } from '@/types';
import { LayoutDashboard, Box } from 'lucide-react';
import { index as artifacts } from '@/routes/artifact';
import { index as models } from '@/routes/model';

export type RegistryNavItem = NavItem & { ignoreNested?: boolean };

/**
 * Entities belonging to the Registry artifact in sidebar order.
 */
export const registryEntities = (): RegistryNavItem[] => [
    {
        title: 'Artifacts',
        href: artifacts().url,
        icon: Box,
    },
    {
        title: 'Models',
        href: models().url,
        icon: Box,
    },
];

/**
 * Full navigation items of the Registry artifact (summary interface, then entities).
 */
export const registryNavItems = (): RegistryNavItem[] => [
    {
        title: 'Summary',
        href: summary().url,
        icon: LayoutDashboard,
        ignoreNested: true,
    },
    ...registryEntities(),
];
