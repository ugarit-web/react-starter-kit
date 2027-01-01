import type { ColumnDef } from '@tanstack/react-table';
import type { User } from '@artifact/users/types/user/user';

/**
 * Default column definitions for Users DataTable.
 */
export const columns: ColumnDef<User, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];

