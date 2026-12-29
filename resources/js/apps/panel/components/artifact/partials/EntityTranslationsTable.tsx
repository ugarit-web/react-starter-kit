import type { ColumnDef } from '@tanstack/react-table';
import { AlertCircle, AlertTriangle } from 'lucide-react';
import { useMemo } from 'react';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';
import type { SharedLocale } from '@/lib/i18n';
import { format, since } from '@/lib/time';
import { DataTable } from '../DataTable';
import type { EntityFieldDefinition } from './EntityStoreForm';

type LocaleLike = SharedLocale & {
    language?: {
        native_name?: string;
        name?: string;
    };
};

type TranslationRow = Record<string, unknown> & {
    locale?: string;
    updated_at?: string;
};

export interface EntityTranslationsTableProps {
    /** Artifact slug (e.g. `geography`). */
    artifact: string;
    /** Kebab-case model name (e.g. `country`). */
    entity: string;
    /** Human-readable identifier of the parent record (e.g. name or id). */
    entityLabel: string;
    /** Translations map keyed by locale code, as returned by the backend Resource. */
    translations?: Record<string, TranslationRow> | TranslationRow[] | null;
    /** Translatable field definitions generated from Scribe's Blueprint. */
    translatableFields: EntityFieldDefinition[];
}

/**
 * Resolve the display name of a locale from `page.props.locales`.
 */
function resolveLocaleDisplayName(locales: LocaleLike[], code: string): string {
    const found = locales.find((loc) => loc.code === code);
    return (
        found?.language?.name ??
        found?.language?.native_name ??
        found?.name ??
        found?.native_name ??
        code
    );
}

/**
 * Reusable translations tab panel matching Vue's `translation/index/Index.vue`:
 * displays red alert when no translations exist, amber alert when locales are missing,
 * and a DataTable of all existing translations with locale badge, fields, and relative timestamps.
 */
export function EntityTranslationsTable({
    artifact,
    entity,
    entityLabel,
    translations,
    translatableFields,
}: EntityTranslationsTableProps) {
    const { t, locale, locales } = useLocale();
    const allLocales = locales as LocaleLike[];

    const rows = useMemo<TranslationRow[]>(() => {
        if (!translations) {
            return [];
        }
        return Array.isArray(translations)
            ? translations
            : Object.values(translations);
    }, [translations]);

    const missingLocales = useMemo(() => {
        const translatedCodes = new Set(
            rows
                .map((row) => (typeof row.locale === 'string' ? row.locale : ''))
                .filter(Boolean),
        );
        return allLocales.filter((loc) => !translatedCodes.has(loc.code));
    }, [allLocales, rows]);

    const hasNoTranslations = rows.length === 0;
    const hasMissingTranslations =
        missingLocales.length > 0 && !hasNoTranslations;

    const modelSingular = t(`${artifact}::${entity}.singular`);

    const columns = useMemo<ColumnDef<TranslationRow, unknown>[]>(() => {
        const cols: ColumnDef<TranslationRow, unknown>[] = [
            {
                accessorKey: 'locale',
                header: t('i18n::language.name'),
                enableHiding: false,
                cell: ({ row }) => {
                    const code = String(row.original.locale ?? '');
                    return (
                        <Badge variant="default">
                            {resolveLocaleDisplayName(allLocales, code)}
                        </Badge>
                    );
                },
            },
        ];

        for (const field of translatableFields) {
            const scoped = `${artifact}::${entity}.attributes.${field.name}.label`;
            const label = t(scoped);
            cols.push({
                accessorKey: field.name,
                header:
                    label !== scoped && label !== ''
                        ? label
                        : field.name.replaceAll('_', ' '),
                cell: ({ getValue }) => {
                    const value = getValue();
                    return (
                        <div className="font-semibold">
                            {value === null || value === undefined || value === ''
                                ? '—'
                                : toDisplayString(value)}
                        </div>
                    );
                },
            });
        }

        const updatedKey = `${artifact}::${entity}.attributes.updated_at.label`;
        const updatedLabel = t(updatedKey);
        cols.push({
            accessorKey: 'updated_at',
            header:
                updatedLabel !== updatedKey && updatedLabel !== ''
                    ? updatedLabel
                    : t('attributes.updated_at.label'),
            cell: ({ row }) => {
                const date = String(row.original.updated_at ?? '');
                if (!date) {
                    return '—';
                }
                return (
                    <div className="flex flex-col">
                        <span className="text-xs font-medium">
                            {since(date, locale)}
                        </span>
                        <span className="text-[10px] text-muted-foreground">
                            {format(date, locale) || date}
                        </span>
                    </div>
                );
            },
        });

        return cols;
    }, [allLocales, artifact, entity, locale, t, translatableFields]);

    const missingDescription = t(
        'presentation.states.missing_translations.description',
        {
            model_singular: modelSingular,
            entity: entityLabel,
            locales: missingLocales
                .map((loc) => resolveLocaleDisplayName(allLocales, loc.code))
                .join(', '),
        },
    ).replaceAll('<strong>', '').replaceAll('</strong>', '');

    return (
        <div className="min-h-0 flex-1 space-y-4">
            {/* No translations alert */}
            {hasNoTranslations && (
                <Alert className="border-destructive/40 bg-destructive/10 text-destructive [&>svg]:text-destructive">
                    <AlertCircle className="size-4" />
                    <AlertTitle>
                        {t('presentation.states.no_translations.title', {
                            model_singular: modelSingular,
                            entity: entityLabel,
                        })}
                    </AlertTitle>
                    <AlertDescription>
                        {t('presentation.states.no_translations.description', {
                            model_singular: modelSingular,
                            entity: entityLabel,
                        })}
                    </AlertDescription>
                </Alert>
            )}

            {/* Missing locales alert */}
            {hasMissingTranslations && (
                <Alert className="border-amber-500/40 bg-amber-500/10 text-amber-700 dark:text-amber-400 [&>svg]:text-amber-600 dark:[&>svg]:text-amber-400">
                    <AlertTriangle className="size-4" />
                    <AlertTitle>
                        {t('presentation.states.missing_translations.title', {
                            model_singular: modelSingular,
                            entity: entityLabel,
                        })}
                    </AlertTitle>
                    <AlertDescription>{missingDescription}</AlertDescription>
                </Alert>
            )}

            {/* Translations DataTable */}
            <DataTable data={rows} columns={columns} />
        </div>
    );
}
