import { Link } from '@inertiajs/react';
import { toDisplayString } from '@/lib/formatValue';
import { Eye, SquareArrowOutUpLeft } from 'lucide-react';
import { useState, type ReactNode } from 'react';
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
import { Separator } from '@/components/ui/separator';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { useLocale } from '@/hooks/use-locale';
import { EntitySummary } from './EntitySummary';

export interface EntityShowDialogProps {
    /** Artifact slug (e.g. `geography`). */
    artifact: string;
    /** Kebab-case model name (e.g. `country`). */
    entity: string;
    /** Record object displayed in the dialog. */
    record: Record<string, unknown>;
    /** Optional URL to the full Show page for the "open in full page" button. */
    showHref?: string;
    /** Optional custom summary content (defaults to `<EntitySummary />`). */
    children?: ReactNode;
    /** Optional footer action buttons (e.g. `UpdateDialog`, `DestroyDialog`). */
    footerActions?: ReactNode;
    /** Renders an icon trigger instead of the text button. */
    asIcon?: boolean;
    /** Optional custom trigger element. */
    trigger?: ReactNode;
}

/**
 * Reusable quick-view dialog matching Vue's `show/Dialog.vue`:
 * localized header (`presentation.show.{title,description}`), separators,
 * summary grid, action buttons footer, and full-page Inertia link shortcut.
 */
export function EntityShowDialog({
    artifact,
    entity,
    record,
    showHref,
    children,
    footerActions,
    asIcon = true,
    trigger,
}: EntityShowDialogProps) {
    const { t, dir } = useLocale();
    const [open, setOpen] = useState(false);

    const modelSingular = t(`${artifact}::${entity}.singular`);
    const entityLabel = toDisplayString(
        record?.name ?? record?.title ?? record?.code ?? record?.id,
    );

    const title = t('presentation.show.title', {
        model_singular: modelSingular,
        entity: entityLabel,
    });
    const description = t('presentation.show.description', {
        model_singular: modelSingular,
        entity: entityLabel,
    });
    const openPageLabel = t('actions.open_in_full_page');

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>
                {trigger ??
                    (asIcon ? (
                        <Button
                            variant="outline"
                            size="sm"
                            aria-label={t('actions.show')}
                            data-test={`show-${entity}-button`}
                        >
                            <Eye className="size-4 text-primary" />
                        </Button>
                    ) : (
                        <Button
                            variant="outline"
                            data-test={`show-${entity}-button`}
                        >
                            {t('actions.show')}
                        </Button>
                    ))}
            </DialogTrigger>

            <DialogContent dir={dir} className="sm:max-w-3xl">
                <DialogHeader>
                    <DialogTitle>{title}</DialogTitle>
                    <DialogDescription>{description}</DialogDescription>
                </DialogHeader>

                <Separator />

                <div>
                    {children ?? (
                        <EntitySummary
                            artifact={artifact}
                            entity={entity}
                            record={record}
                        />
                    )}
                </div>

                {(footerActions || showHref) && (
                    <>
                        <Separator />
                        <DialogFooter>
                            <div className="flex w-full items-center justify-between gap-4">
                                <div className="flex items-center gap-2">
                                    {footerActions}
                                </div>

                                {showHref && (
                                    <TooltipProvider delayDuration={0}>
                                        <Tooltip>
                                            <TooltipTrigger asChild>
                                                <Button
                                                    asChild
                                                    type="button"
                                                    variant="outline"
                                                    size="icon"
                                                    aria-label={openPageLabel}
                                                    onClick={() => setOpen(false)}
                                                >
                                                    <Link href={showHref}>
                                                        <SquareArrowOutUpLeft className="size-4" />
                                                    </Link>
                                                </Button>
                                            </TooltipTrigger>
                                            <TooltipContent>
                                                <p>{openPageLabel}</p>
                                            </TooltipContent>
                                        </Tooltip>
                                    </TooltipProvider>
                                )}
                            </div>
                        </DialogFooter>
                    </>
                )}
            </DialogContent>
        </Dialog>
    );
}
