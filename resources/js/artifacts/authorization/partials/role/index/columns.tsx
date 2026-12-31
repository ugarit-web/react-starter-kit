import type { ColumnDef } from '@tanstack/react-table';
import type { Role } from '@artifact/authorization/types/role/role';

/**
 * Default column definitions for Roles DataTable.
 */
export const columns: ColumnDef<Role, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
