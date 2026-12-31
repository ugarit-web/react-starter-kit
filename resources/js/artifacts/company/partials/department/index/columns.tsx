import type { ColumnDef } from '@tanstack/react-table';
import type { Department } from '@artifact/company/types/department/department';

/**
 * Default column definitions for Departments DataTable.
 */
export const columns: ColumnDef<Department, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
