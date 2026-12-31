import type { PermissionCollection } from '@artifact/authorization/types/permission/permission';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/permission';

interface Props {
    permissions: PermissionCollection;
}

/**
 * Permissions table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ permissions: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="authorization"
            entity="permission"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'name', 'artifact', 'resource', 'action', 'display_name', 'updated_at']}
        />
    );
}
