import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';

interface ReadProps {
    rows: Record<string, unknown>[];
    baseUrl?: string;
}

/**
 * Decoupled Read table partial for authentication::login-audit.
 */
export function Read({ rows, baseUrl }: ReadProps) {
    return (
        <EntityReadTable
            artifact="authentication"
            entity="login-audit"
            rows={rows}
            baseUrl={baseUrl}
        />
    );
}
export default Read;
