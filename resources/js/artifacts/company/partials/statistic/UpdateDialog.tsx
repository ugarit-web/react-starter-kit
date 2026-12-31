import { EntityUpdateDialog } from '@/apps/panel/components/artifact/partials/EntityUpdateDialog';

interface UpdateDialogProps {
    record: Record<string, unknown>;
    submitUrl?: string;
}

/**
 * Decoupled UpdateDialog partial for company::statistic.
 */
export function UpdateDialog({ record, submitUrl }: UpdateDialogProps) {
    return (
        <EntityUpdateDialog
            artifact="company"
            entity="statistic"
            record={record}
            submitUrl={submitUrl}
        />
    );
}
export default UpdateDialog;
