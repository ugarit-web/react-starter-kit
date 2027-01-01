import type { UserCollection } from '@artifact/users/types/user/user';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/user';

interface Props {
    users: UserCollection;
}

/**
 * Users table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ users: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="users"
            entity="user"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
        />
    );
}

