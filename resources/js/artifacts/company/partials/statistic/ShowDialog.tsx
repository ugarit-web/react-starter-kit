import { EntityShowDialog } from '@/apps/panel/components/artifact/partials/EntityShowDialog';

interface ShowDialogProps {
    record: Record<string, unknown>;
}

/**
 * Decoupled ShowDialog partial for company::statistic.
 */
export function ShowDialog({ record }: ShowDialogProps) {
    return (
        <EntityShowDialog
            artifact="company"
            entity="statistic"
            record={record}
        />
    );
}
export default ShowDialog;
