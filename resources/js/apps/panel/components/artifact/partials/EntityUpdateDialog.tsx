import { useForm } from '@inertiajs/react';
import { Loader2, Pencil } from 'lucide-react';
import { useState, type FormEvent } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

export interface EntityUpdateDialogProps {
    artifact: string;
    entity: string;
    record: Record<string, unknown>;
    submitUrl?: string;
    asIcon?: boolean;
}

const SKIP = new Set(['id', 'created_at', 'updated_at', 'deleted_at', 'translations']);

/**
 * Reusable modal edit dialog with localized Arabic/English field labels and placeholders.
 */
export function EntityUpdateDialog({
    artifact,
    entity,
    record,
    submitUrl,
    asIcon = false,
}: EntityUpdateDialogProps) {
    const { t, dir } = useLocale();
    const [open, setOpen] = useState(false);

    const resolveLabel = (key: string): string => {
        const scoped = `${artifact}::${entity}.attributes.${key}.label`;
        const val = t(scoped);
        return val !== scoped && val !== '' ? val : key.replaceAll('_', ' ');
    };

    const resolvePlaceholder = (key: string): string | undefined => {
        const scoped = `${artifact}::${entity}.attributes.${key}.placeholder`;
        const val = t(scoped);
        return val !== scoped && val !== '' ? val : undefined;
    };

    const editableEntries = Object.entries(record).filter(
        ([key, val]) => !SKIP.has(key) && typeof val !== 'object',
    );

    const initialData: Record<string, string> = {};
    for (const [key, val] of editableEntries) {
        initialData[key] = toDisplayString(val);
    }

    const form = useForm<Record<string, string>>(initialData);
    const title = `${t('actions.edit')} — ${t(`${artifact}::${entity}.singular`)}`;

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();
        if (!submitUrl) {
            setOpen(false);
            return;
        }

        form.put(submitUrl, {
            preserveScroll: true,
            onSuccess: () => {
                setOpen(false);
            },
        });
    };

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>
                {asIcon ? (
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        aria-label={t('actions.edit')}
                        data-test={`update-${entity}-button`}
                    >
                        <Pencil className="size-4 text-primary" />
                    </Button>
                ) : (
                    <Button
                        type="button"
                        variant="outline"
                        className="border-primary text-primary hover:bg-primary/10 hover:text-primary"
                        data-test={`update-${entity}-button`}
                    >
                        {t('actions.edit')}
                    </Button>
                )}
            </DialogTrigger>
            <DialogContent dir={dir} className="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>{title}</DialogTitle>
                    <DialogDescription>
                        {t(`${artifact}::artifact.name`)} —{' '}
                        {t(`${artifact}::${entity}.plural_definite`)}
                    </DialogDescription>
                </DialogHeader>
                <form
                    onSubmit={handleSubmit}
                    className="max-h-[65vh] space-y-4 overflow-y-auto px-1"
                >
                    {editableEntries.map(([key]) => (
                        <div key={key} className="space-y-1.5">
                            <Label htmlFor={`update-${entity}-${key}`}>
                                {resolveLabel(key)}
                            </Label>
                            <Input
                                id={`update-${entity}-${key}`}
                                placeholder={resolvePlaceholder(key)}
                                value={form.data[key] ?? ''}
                                onChange={(event) =>
                                    form.setData(key, event.target.value)
                                }
                            />
                            <InputError message={form.errors[key]} />
                        </div>
                    ))}
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setOpen(false)}
                        >
                            {t('actions.cancel')}
                        </Button>
                        <Button
                            type="submit"
                            disabled={form.processing || !form.isDirty}
                        >
                            {form.processing && (
                                <Loader2 className="me-1.5 size-4 animate-spin" />
                            )}
                            {t('actions.save')}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}
