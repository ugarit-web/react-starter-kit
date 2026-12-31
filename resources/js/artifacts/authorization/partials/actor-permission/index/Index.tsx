import type { ActorPermissionCollection } from '@artifact/authorization/types/actor-permission/actor-permission';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/actor-permission';

interface Props {
    actorPermissions: ActorPermissionCollection;
}

/**
 * ActorPermissions table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ actorPermissions: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="authorization"
            entity="actor-permission"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'is_granted', 'expires_at', 'updated_at']}
        />
    );
}
