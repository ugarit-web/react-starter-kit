import type { ColumnDef } from '@tanstack/react-table';
import type { Entity } from '@artifact/identity/types/entity/entity';

/**
 * Default column definitions for Entities DataTable.
 */
export const columns: ColumnDef<Entity, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
