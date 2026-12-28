import { router } from '@inertiajs/react';
import { Loader2, Trash2 } from 'lucide-react';
import { useState } from 'react';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import { Button } from '@/components/ui/button';
import { useLocale } from '@/hooks/use-locale';

interface ConfirmDeleteDialogProps {
    href: string;
    title?: string;
    description?: string;
    onDeleted?: () => void;
    triggerLabel?: string;
    asIcon?: boolean;
}

/**
 * Reusable confirmation dialog executing an Inertia DELETE request with server flash feedback.
 */
export function ConfirmDeleteDialog({
    href,
    title,
    description,
    onDeleted,
    triggerLabel,
    asIcon = false,
}: ConfirmDeleteDialogProps) {
    const { t, dir } = useLocale();
    const [open, setOpen] = useState(false);
    const [processing, setProcessing] = useState(false);

    const handleConfirm = () => {
        setProcessing(true);
        router.delete(href, {
            preserveScroll: true,
            onSuccess: () => {
                setOpen(false);
                onDeleted?.();
            },
            onFinish: () => {
                setProcessing(false);
            },
        });
    };

    return (
        <AlertDialog open={open} onOpenChange={setOpen}>
            <AlertDialogTrigger asChild>
                {asIcon && !triggerLabel ? (
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        aria-label={t('actions.destroy')}
                    >
                        <Trash2 className="size-4 text-destructive" />
                    </Button>
                ) : (
                    <Button
                        type="button"
                        variant="outline"
                        className="border-destructive text-destructive hover:bg-destructive/10 hover:text-destructive"
                        aria-label={triggerLabel ?? t('actions.destroy')}
                    >
                        {triggerLabel ?? t('actions.destroy')}
                    </Button>
                )}
            </AlertDialogTrigger>
            <AlertDialogContent dir={dir}>
                <AlertDialogHeader>
                    <AlertDialogTitle>
                        {title ?? t('actions.delete')}
                    </AlertDialogTitle>
                    <AlertDialogDescription>
                        {description ?? t('feedback.proceed_with_caution')}
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel disabled={processing}>
                        {t('actions.cancel')}
                    </AlertDialogCancel>
                    <AlertDialogAction
                        disabled={processing}
                        onClick={(event) => {
                            event.preventDefault();
                            handleConfirm();
                        }}
                        className="bg-destructive text-white hover:bg-destructive/90"
                    >
                        {processing && (
                            <Loader2 className="me-1.5 size-4 animate-spin" />
                        )}
                        {t('actions.delete')}
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    );
}
