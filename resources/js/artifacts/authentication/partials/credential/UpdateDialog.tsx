import { EntityUpdateDialog } from '@/apps/panel/components/artifact/partials/EntityUpdateDialog';

interface UpdateDialogProps {
    record: Record<string, unknown>;
    submitUrl?: string;
}

/**
 * Decoupled UpdateDialog partial for authentication::credential.
 */
export function UpdateDialog({ record, submitUrl }: UpdateDialogProps) {
    return (
        <EntityUpdateDialog
            artifact="authentication"
            entity="credential"
            record={record}
            submitUrl={submitUrl}
        />
    );
}
export default UpdateDialog;
