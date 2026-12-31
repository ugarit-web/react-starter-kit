import {
    EntityStoreDialog,
    type EntityFieldDefinition,
} from '@/apps/panel/components/artifact/partials/EntityStoreDialog';

interface StoreDialogProps {
    submitUrl?: string;
    fields?: EntityFieldDefinition[];
    triggerLabel?: string;
}

/**
 * Decoupled StoreDialog partial for authentication::personal-access-token.
 */
export function StoreDialog({
    submitUrl,
    fields,
    triggerLabel,
}: StoreDialogProps) {
    return (
        <EntityStoreDialog
            artifact="authentication"
            entity="personal-access-token"
            submitUrl={submitUrl}
            fields={fields}
            triggerLabel={triggerLabel}
        />
    );
}
export default StoreDialog;
