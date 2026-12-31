import { EntityUpdateDialog } from '@/apps/panel/components/artifact/partials/EntityUpdateDialog';

interface UpdateDialogProps {
    record: Record<string, unknown>;
    submitUrl?: string;
}

/**
 * Decoupled UpdateDialog partial for authentication::password.
 */
export function UpdateDialog({ record, submitUrl }: UpdateDialogProps) {
    return (
        <EntityUpdateDialog
            artifact="authentication"
            entity="password"
            record={record}
            submitUrl={submitUrl}
        />
    );
}
export default UpdateDialog;
