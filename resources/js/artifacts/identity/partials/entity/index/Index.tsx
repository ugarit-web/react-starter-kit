import type { EntityCollection } from '@artifact/identity/types/entity/entity';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/entity';

interface Props {
    entities: EntityCollection;
}

/**
 * Entities table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ entities: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="identity"
            entity="entity"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'status', 'updated_at']}
        />
    );
}
