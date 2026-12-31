import { EntityReadTable } from '@/apps/panel/components/artifact/partials/EntityReadTable';

interface ReadProps {
    rows: Record<string, unknown>[];
    baseUrl?: string;
}

/**
 * Decoupled Read table partial for company::sector.
 */
export function Read({ rows, baseUrl }: ReadProps) {
    return (
        <EntityReadTable
            artifact="company"
            entity="sector"
            rows={rows}
            baseUrl={baseUrl}
        />
    );
}
export default Read;
