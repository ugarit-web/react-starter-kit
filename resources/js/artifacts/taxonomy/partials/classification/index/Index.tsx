import type { ClassificationCollection } from '@artifact/taxonomy/types/classification/classification';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/classification';

interface Props {
    classifications: ClassificationCollection;
}

/**
 * Classifications table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ classifications: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="taxonomy"
            entity="classification"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'active', 'updated_at']}
        />
    );
}
