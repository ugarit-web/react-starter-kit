import { show as summary } from '@/routes/taxonomy/artifact';
import type { NavItem } from '@/types';
import { LayoutDashboard, Box } from 'lucide-react';
import { index as groups } from '@/routes/group';
import { index as types } from '@/routes/type';
import { index as behaviors } from '@/routes/behavior';
import { index as classifications } from '@/routes/classification';

export type TaxonomyNavItem = NavItem & { ignoreNested?: boolean };

/**
 * Entities belonging to the Taxonomy artifact in sidebar order.
 */
export const taxonomyEntities = (): TaxonomyNavItem[] => [
    {
        title: 'Groups',
        href: groups().url,
        icon: Box,
    },
    {
        title: 'Types',
        href: types().url,
        icon: Box,
    },
    {
        title: 'Behaviors',
        href: behaviors().url,
        icon: Box,
    },
    {
        title: 'Classifications',
        href: classifications().url,
        icon: Box,
    },
];

/**
 * Full navigation items of the Taxonomy artifact (summary interface, then entities).
 */
export const taxonomyNavItems = (): TaxonomyNavItem[] => [
    {
        title: 'Summary',
        href: summary().url,
        icon: LayoutDashboard,
        ignoreNested: true,
    },
    ...taxonomyEntities(),
];
