import type { GroupCollection } from '@artifact/taxonomy/types/group/group';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/group';

interface Props {
    groups: GroupCollection;
}

/**
 * Groups table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ groups: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="taxonomy"
            entity="group"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'slug', 'active', 'name', 'updated_at']}
        />
    );
}
