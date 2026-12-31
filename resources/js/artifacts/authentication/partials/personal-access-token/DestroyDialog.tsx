import { EntityDestroyDialog } from '@/apps/panel/components/artifact/partials/EntityDestroyDialog';

interface DestroyDialogProps {
    href: string;
    onDeleted?: () => void;
}

/**
 * Decoupled DestroyDialog partial for authentication::personal-access-token.
 */
export function DestroyDialog({ href, onDeleted }: DestroyDialogProps) {
    return <EntityDestroyDialog href={href} onDeleted={onDeleted} />;
}
export default DestroyDialog;
