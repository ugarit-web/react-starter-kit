import type { ArtifactCollection } from '@artifact/registry/types/artifact/artifact';
import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';
import { index } from '@/routes/artifact';

interface Props {
    artifacts: ArtifactCollection;
}

/**
 * Artifacts table partial using Ugarit's shared TanStack DataTable.
 */
export default function Read({ artifacts: input }: Props) {
    const rows = Array.isArray(input)
        ? input
        : Array.isArray(input?.data)
          ? input.data
          : [];

    return (
        <EntityReadTable
            artifact="registry"
            entity="artifact"
            rows={rows as unknown as Record<string, unknown>[]}
            baseUrl={index().url}
        />
    );
}
