import type { ColumnDef } from '@tanstack/react-table';
import type { Group } from '@artifact/taxonomy/types/group/group';

/**
 * Default column definitions for Groups DataTable.
 */
export const columns: ColumnDef<Group, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
