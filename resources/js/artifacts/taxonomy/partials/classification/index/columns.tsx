import type { ColumnDef } from '@tanstack/react-table';
import type { Classification } from '@artifact/taxonomy/types/classification/classification';

/**
 * Default column definitions for Classifications DataTable.
 */
export const columns: ColumnDef<Classification, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
