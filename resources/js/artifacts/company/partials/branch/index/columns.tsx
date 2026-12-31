import type { ColumnDef } from '@tanstack/react-table';
import type { Branch } from '@artifact/company/types/branch/branch';

/**
 * Default column definitions for Branches DataTable.
 */
export const columns: ColumnDef<Branch, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
