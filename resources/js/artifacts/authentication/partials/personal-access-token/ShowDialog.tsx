import { EntityShowDialog } from '@/apps/panel/components/artifact/partials/EntityShowDialog';

interface ShowDialogProps {
    record: Record<string, unknown>;
}

/**
 * Decoupled ShowDialog partial for authentication::personal-access-token.
 */
export function ShowDialog({ record }: ShowDialogProps) {
    return (
        <EntityShowDialog
            artifact="authentication"
            entity="personal-access-token"
            record={record}
        />
    );
}
export default ShowDialog;
