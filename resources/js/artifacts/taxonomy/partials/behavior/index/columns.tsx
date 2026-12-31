import type { ColumnDef } from '@tanstack/react-table';
import type { Behavior } from '@artifact/taxonomy/types/behavior/behavior';

/**
 * Default column definitions for Behaviors DataTable.
 */
export const columns: ColumnDef<Behavior, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
