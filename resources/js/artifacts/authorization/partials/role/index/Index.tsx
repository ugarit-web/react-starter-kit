import type { RoleCollection } from '@artifact/authorization/types/role/role';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/role';

interface Props {
    roles: RoleCollection;
}

/**
 * Roles table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ roles: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="authorization"
            entity="role"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'name', 'slug', 'scope', 'is_system', 'display_name', 'updated_at']}
        />
    );
}
