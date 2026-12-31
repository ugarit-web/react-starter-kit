import { show as summary } from '@/routes/company/artifact';
import type { NavItem } from '@/types';
import { LayoutDashboard, Box } from 'lucide-react';
import { index as branches } from '@/routes/branch';
import { index as departments } from '@/routes/department';

export type CompanyNavItem = NavItem & { ignoreNested?: boolean };

/**
 * Entities belonging to the Company artifact in sidebar order.
 */
export const companyEntities = (): CompanyNavItem[] => [
    {
        title: 'Branches',
        href: branches().url,
        icon: Box,
    },
    {
        title: 'Departments',
        href: departments().url,
        icon: Box,
    },
];

/**
 * Full navigation items of the Company artifact (summary interface, then entities).
 */
export const companyNavItems = (): CompanyNavItem[] => [
    {
        title: 'Summary',
        href: summary().url,
        icon: LayoutDashboard,
        ignoreNested: true,
    },
    ...companyEntities(),
];
