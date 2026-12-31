import { EntityUpdateDialog } from '@/apps/panel/components/artifact/partials/EntityUpdateDialog';

interface UpdateDialogProps {
    record: Record<string, unknown>;
    submitUrl?: string;
}

/**
 * Decoupled UpdateDialog partial for authentication::login-audit.
 */
export function UpdateDialog({ record, submitUrl }: UpdateDialogProps) {
    return (
        <EntityUpdateDialog
            artifact="authentication"
            entity="login-audit"
            record={record}
            submitUrl={submitUrl}
        />
    );
}
export default UpdateDialog;
