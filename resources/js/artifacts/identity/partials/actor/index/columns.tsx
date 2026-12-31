import type { ColumnDef } from '@tanstack/react-table';
import type { Actor } from '@artifact/identity/types/actor/actor';

/**
 * Default column definitions for Actors DataTable.
 */
export const columns: ColumnDef<Actor, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
