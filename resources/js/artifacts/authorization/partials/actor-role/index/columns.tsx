import type { ColumnDef } from '@tanstack/react-table';
import type { ActorRole } from '@artifact/authorization/types/actor-role/actor-role';

/**
 * Default column definitions for ActorRoles DataTable.
 */
export const columns: ColumnDef<ActorRole, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
