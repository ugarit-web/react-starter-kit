import { show as summary } from '@/routes/users/artifact';
import type { NavItem } from '@/types';
import { LayoutDashboard, User } from 'lucide-react';
import { index as userIndex } from '@/routes/user';

export type UsersNavItem = NavItem & { ignoreNested?: boolean };

/**
 * Entities belonging to the Users artifact in sidebar order.
 */
export const usersEntities = (): UsersNavItem[] => [
    {
            title: 'Users',
            href: userIndex().url,
            icon: User,
        },
];

/**
 * Full navigation items of the Users artifact (summary interface, then entities).
 */
export const usersNavItems = (): UsersNavItem[] => [
    {
        title: 'Summary',
        href: summary().url,
        icon: LayoutDashboard,
        ignoreNested: true,
    },
    ...usersEntities(),
];

