import type { TypeCollection } from '@artifact/taxonomy/types/type/type';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/type';

interface Props {
    types: TypeCollection;
}

/**
 * Types table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ types: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="taxonomy"
            entity="type"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'slug', 'active', 'name', 'description', 'updated_at']}
        />
    );
}
