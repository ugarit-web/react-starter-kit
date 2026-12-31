import type { ModelCollection } from '@artifact/registry/types/model/model';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/model';

interface Props {
    models: ModelCollection;
}

/**
 * Models table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ models: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="registry"
            entity="model"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'name', 'class_path', 'is_active', 'display_name', 'updated_at']}
        />
    );
}
