import type { ColumnDef } from '@tanstack/react-table';
import type { Artifact } from '@artifact/registry/types/artifact/artifact';

/**
 * Default column definitions for Artifacts DataTable.
 */
export const columns: ColumnDef<Artifact, unknown>[] = [
    { accessorKey: 'id', header: 'ID' },
];
