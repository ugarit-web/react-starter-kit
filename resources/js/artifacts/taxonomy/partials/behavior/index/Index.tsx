import type { BehaviorCollection } from '@artifact/taxonomy/types/behavior/behavior';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/behavior';

interface Props {
    behaviors: BehaviorCollection;
}

/**
 * Behaviors table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ behaviors: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="taxonomy"
            entity="behavior"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'slug', 'active', 'updated_at']}
        />
    );
}
