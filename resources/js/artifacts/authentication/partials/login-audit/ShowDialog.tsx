import { EntityShowDialog } from '@/apps/panel/components/artifact/partials/EntityShowDialog';

interface ShowDialogProps {
    record: Record<string, unknown>;
}

/**
 * Decoupled ShowDialog partial for authentication::login-audit.
 */
export function ShowDialog({ record }: ShowDialogProps) {
    return (
        <EntityShowDialog
            artifact="authentication"
            entity="login-audit"
            record={record}
        />
    );
}
export default ShowDialog;
