import type { ColumnDef } from '@tanstack/react-table';
import type { Permission } from '@artifact/authorization/types/permission/permission';

/**
 * Default column definitions for Permissions DataTable.
 */
export const columns: ColumnDef<Permission, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
