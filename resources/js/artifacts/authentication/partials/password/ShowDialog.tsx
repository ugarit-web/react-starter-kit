import { EntityShowDialog } from '@/apps/panel/components/artifact/partials/EntityShowDialog';

interface ShowDialogProps {
    record: Record<string, unknown>;
}

/**
 * Decoupled ShowDialog partial for authentication::password.
 */
export function ShowDialog({ record }: ShowDialogProps) {
    return (
        <EntityShowDialog
            artifact="authentication"
            entity="password"
            record={record}
        />
    );
}
export default ShowDialog;
