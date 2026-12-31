import { show as summary } from '@/routes/authorization/artifact';
import type { NavItem } from '@/types';
import { LayoutDashboard, Box } from 'lucide-react';
import { index as roles } from '@/routes/role';
import { index as permissions } from '@/routes/permission';
import { index as rolePermissions } from '@/routes/role-permission';
import { index as actorRoles } from '@/routes/actor-role';
import { index as actorPermissions } from '@/routes/actor-permission';

export type AuthorizationNavItem = NavItem & { ignoreNested?: boolean };

/**
 * Entities belonging to the Authorization artifact in sidebar order.
 */
export const authorizationEntities = (): AuthorizationNavItem[] => [
    {
        title: 'Roles',
        href: roles().url,
        icon: Box,
    },
    {
        title: 'Permissions',
        href: permissions().url,
        icon: Box,
    },
    {
        title: 'RolePermissions',
        href: rolePermissions().url,
        icon: Box,
    },
    {
        title: 'ActorRoles',
        href: actorRoles().url,
        icon: Box,
    },
    {
        title: 'ActorPermissions',
        href: actorPermissions().url,
        icon: Box,
    },
];

/**
 * Full navigation items of the Authorization artifact (summary interface, then entities).
 */
export const authorizationNavItems = (): AuthorizationNavItem[] => [
    {
        title: 'Summary',
        href: summary().url,
        icon: LayoutDashboard,
        ignoreNested: true,
    },
    ...authorizationEntities(),
];
