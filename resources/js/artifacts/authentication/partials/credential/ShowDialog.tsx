import { EntityShowDialog } from '@/apps/panel/components/artifact/partials/EntityShowDialog';

interface ShowDialogProps {
    record: Record<string, unknown>;
}

/**
 * Decoupled ShowDialog partial for authentication::credential.
 */
export function ShowDialog({ record }: ShowDialogProps) {
    return (
        <EntityShowDialog
            artifact="authentication"
            entity="credential"
            record={record}
        />
    );
}
export default ShowDialog;
