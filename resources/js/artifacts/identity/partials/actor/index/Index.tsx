import type { ActorCollection } from '@artifact/identity/types/actor/actor';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/actor';

interface Props {
    actors: ActorCollection;
}

/**
 * Actors table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ actors: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="identity"
            entity="actor"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'is_active', 'display_name', 'bio', 'updated_at']}
        />
    );
}
