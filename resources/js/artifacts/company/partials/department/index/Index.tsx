import type { DepartmentCollection } from '@artifact/company/types/department/department';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/department';

interface Props {
    departments: DepartmentCollection;
}

/**
 * Departments table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ departments: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="company"
            entity="department"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
            columnKeys={['id', 'name', 'slug', 'active', 'updated_at']}
        />
    );
}
