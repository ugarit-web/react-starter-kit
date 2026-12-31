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
 * Decoupled StoreDialog partial for authentication::login-audit.
 */
export function StoreDialog({
    submitUrl,
    fields,
    triggerLabel,
}: StoreDialogProps) {
    return (
        <EntityStoreDialog
            artifact="authentication"
            entity="login-audit"
            submitUrl={submitUrl}
            fields={fields}
            triggerLabel={triggerLabel}
        />
    );
}
export default StoreDialog;
