import { Plus } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { useLocale } from '@/hooks/use-locale';
import {
    EntityStoreForm,
    type EntityFieldDefinition,
} from './EntityStoreForm';

export type { EntityFieldDefinition };

export interface EntityStoreDialogProps {
    artifact: string;
    entity: string;
    submitUrl?: string;
    createHref?: string;
    fields?: EntityFieldDefinition[];
    triggerLabel?: string;
    asIcon?: boolean;
}

/**
 * Create dialog partial matching Vue's `store/Dialog.vue.stub`, wrapping `EntityStoreForm`.
 */
export function EntityStoreDialog({
    artifact,
    entity,
    submitUrl,
    createHref,
    fields,
    triggerLabel,
    asIcon = false,
}: EntityStoreDialogProps) {
    const { t, dir } = useLocale();
    const [open, setOpen] = useState(false);

    const modelSingular = t(`${artifact}::${entity}.singular`);
    const title = t('presentation.create.title', {
        model_singular: modelSingular,
    });
    const description = t('presentation.create.description', {
        model_singular: modelSingular,
    });

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>
                <div className="flex items-center">
                    {!asIcon && (
                        <Button
                            className="hidden lg:flex"
                            data-test={`create-${entity}-button`}
                        >
                            <Plus className="me-1.5 size-4" />
                            {triggerLabel ?? t('actions.create')}
                        </Button>
                    )}

                    <Button
                        variant={asIcon ? 'outline' : 'default'}
                        size={asIcon ? 'sm' : 'icon'}
                        className={!asIcon ? 'lg:hidden' : undefined}
                        data-test={`create-${entity}-button`}
                        aria-label={triggerLabel ?? t('actions.create')}
                    >
                        <Plus
                            className={
                                asIcon ? 'size-4 text-primary' : 'size-4'
                            }
                        />
                    </Button>
                </div>
            </DialogTrigger>

            <DialogContent dir={dir} className="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>{title}</DialogTitle>
                    <DialogDescription>{description}</DialogDescription>
                </DialogHeader>

                <EntityStoreForm
                    artifact={artifact}
                    entity={entity}
                    submitUrl={submitUrl}
                    createHref={createHref}
                    inDialog
                    fields={fields}
                    onSuccess={() => setOpen(false)}
                    onOpenPage={() => setOpen(false)}
                />
            </DialogContent>
        </Dialog>
    );
}
