import type { RolePermissionCollection } from '@artifact/authorization/types/role-permission/role-permission';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/role-permission';

interface Props {
    rolePermissions: RolePermissionCollection;
}

/**
 * RolePermissions table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ rolePermissions: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="authorization"
            entity="role-permission"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'updated_at']}
        />
    );
}
