import type { ColumnDef } from '@tanstack/react-table';
import type { RolePermission } from '@artifact/authorization/types/role-permission/role-permission';

/**
 * Default column definitions for RolePermissions DataTable.
 */
export const columns: ColumnDef<RolePermission, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
