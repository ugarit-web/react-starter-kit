import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';

interface ReadProps {
    rows: Record<string, unknown>[];
    baseUrl?: string;
}

/**
 * Decoupled Read table partial for authentication::personal-access-token.
 */
export function Read({ rows, baseUrl }: ReadProps) {
    return (
        <EntityReadTable
            artifact="authentication"
            entity="personal-access-token"
            rows={rows}
            baseUrl={baseUrl}
        />
    );
}
export default Read;
