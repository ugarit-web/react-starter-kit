import type { ColumnDef } from '@tanstack/react-table';
import type { ActorPermission } from '@artifact/authorization/types/actor-permission/actor-permission';

/**
 * Default column definitions for ActorPermissions DataTable.
 */
export const columns: ColumnDef<ActorPermission, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
