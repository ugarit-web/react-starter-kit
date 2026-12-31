import type { BranchCollection } from '@artifact/company/types/branch/branch';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/branch';

interface Props {
    branches: BranchCollection;
}

/**
 * Branches table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ branches: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="company"
            entity="branch"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'name', 'slug', 'active', 'updated_at']}
        />
    );
}
