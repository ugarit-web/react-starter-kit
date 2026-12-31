import type { ActorRoleCollection } from '@artifact/authorization/types/actor-role/actor-role';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/actor-role';

interface Props {
    actorRoles: ActorRoleCollection;
}

/**
 * ActorRoles table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ actorRoles: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="authorization"
            entity="actor-role"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'expires_at', 'updated_at']}
        />
    );
}
