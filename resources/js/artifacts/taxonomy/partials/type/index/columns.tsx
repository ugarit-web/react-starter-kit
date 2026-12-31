import type { ColumnDef } from '@tanstack/react-table';
import type { Type } from '@artifact/taxonomy/types/type/type';

/**
 * Default column definitions for Types DataTable.
 */
export const columns: ColumnDef<Type, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
