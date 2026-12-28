import {
    AlignLeft,
    Calendar,
    CalendarDays,
    Clock,
    Coins,
    Hash,
    Link2,
    RefreshCw,
    ToggleLeft,
    Type,
} from 'lucide-react';
import { useLocale } from '@/hooks/use-locale';
import { format, since } from '@/lib/time';
import type {
    EntityFieldDefinition,
    EntityFieldKind,
} from './EntityStoreForm';

export interface EntitySummaryProps {
    /** Artifact slug (e.g. `geography`). */
    artifact: string;
    /** Kebab-case model name (e.g. `country`). */
    entity: string;
    /** Record object returned from backend Resource. */
    record: Record<string, unknown>;
    /** Blueprint-generated field definitions (plain + translatable). */
    fields?: EntityFieldDefinition[];
}

/**
 * Resolve the Lucide icon matching a Blueprint field kind (mirrors `VueStack::KIND_ICONS`).
 */
function FieldIcon({ kind }: { kind?: EntityFieldKind }) {
    const cls = 'size-4 text-muted-foreground';
    switch (kind) {
        case 'text':
            return <AlignLeft className={cls} />;
        case 'integer':
            return <Hash className={cls} />;
        case 'decimal':
            return <Coins className={cls} />;
        case 'boolean':
            return <ToggleLeft className={cls} />;
        case 'date':
            return <Calendar className={cls} />;
        case 'datetime':
            return <Clock className={cls} />;
        case 'foreign':
            return <Link2 className={cls} />;
        default:
            return <Type className={cls} />;
    }
}

/**
 * Reusable entity summary grid matching Vue's `summary/Summary.vue`:
 * responsive 1/2/3-column layout with muted icon tiles, localized status badges,
 * and relative timestamps (`since()`).
 */
export function EntitySummary({
    artifact,
    entity,
    record,
    fields,
}: EntitySummaryProps) {
    const { t, locale } = useLocale();

    const resolveLabel = (key: string): string => {
        const scoped = `${artifact}::${entity}.attributes.${key}.label`;
        const val = t(scoped);
        return val !== scoped && val !== '' ? val : key.replaceAll('_', ' ');
    };

    const resolvedFields: EntityFieldDefinition[] =
        fields && fields.length > 0
            ? fields
            : Object.keys(record ?? {})
                  .filter(
                      (key) =>
                          !key.startsWith('_') &&
                          key !== 'id' &&
                          key !== 'created_at' &&
                          key !== 'updated_at' &&
                          key !== 'deleted_at' &&
                          key !== 'translations',
                  )
                  .map((name) => ({
                      name,
                      kind:
                          typeof record[name] === 'boolean'
                              ? 'boolean'
                              : typeof record[name] === 'number'
                                ? 'integer'
                                : 'string',
                  }));

    const formatValue = (
        field: EntityFieldDefinition,
        value: unknown,
    ): string => {
        if (value === null || value === undefined || value === '') {
            return '—';
        }
        if (field.kind === 'boolean' || typeof value === 'boolean') {
            if (field.name === 'active') {
                return value
                    ? t('statuses.activation.active')
                    : t('statuses.activation.inactive');
            }
            return value
                ? t('statuses.activation.active')
                : t('statuses.activation.inactive');
        }
        if (field.kind === 'date' || field.kind === 'datetime') {
            return format(String(value), locale) || String(value);
        }
        if (typeof value === 'object') {
            const obj = value as Record<string, unknown>;
            return String(
                obj.name ?? obj.title ?? obj.code ?? JSON.stringify(obj),
            );
        }
        return String(value);
    };

    const createdAt =
        typeof record?.created_at === 'string' ? record.created_at : null;
    const updatedAt =
        typeof record?.updated_at === 'string' ? record.updated_at : null;

    return (
        <div className="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3">
            {resolvedFields.map((field) => (
                <div
                    key={field.name}
                    className="flex min-w-0 items-start gap-3"
                >
                    <div className="shrink-0 rounded-lg bg-muted p-2">
                        <FieldIcon kind={field.kind} />
                    </div>
                    <div className="flex min-w-0 flex-col gap-1 text-start">
                        <span className="truncate text-xs font-medium uppercase tracking-wider text-muted-foreground">
                            {resolveLabel(field.name)}
                        </span>
                        <span className="break-words text-xs font-semibold">
                            {formatValue(field, record?.[field.name])}
                        </span>
                    </div>
                </div>
            ))}

            {/* Created at */}
            {createdAt && (
                <div className="flex min-w-0 items-start gap-3">
                    <div className="shrink-0 rounded-lg bg-muted p-2">
                        <CalendarDays className="size-4 text-muted-foreground" />
                    </div>
                    <div className="flex min-w-0 flex-col gap-1 text-start">
                        <span className="truncate text-xs font-medium uppercase tracking-wider text-muted-foreground">
                            {resolveLabel('created_at')}
                        </span>
                        <span className="break-words text-xs text-primary">
                            {since(createdAt, locale)}
                        </span>
                        <span className="break-words text-xs font-semibold">
                            {format(createdAt, locale) || createdAt}
                        </span>
                    </div>
                </div>
            )}

            {/* Updated at */}
            {updatedAt && (
                <div className="flex min-w-0 items-start gap-3">
                    <div className="shrink-0 rounded-lg bg-muted p-2">
                        <RefreshCw className="size-4 text-muted-foreground" />
                    </div>
                    <div className="flex min-w-0 flex-col gap-1 text-start">
                        <span className="truncate text-xs font-medium uppercase tracking-wider text-muted-foreground">
                            {resolveLabel('updated_at')}
                        </span>
                        <span className="break-words text-xs text-primary">
                            {since(updatedAt, locale)}
                        </span>
                        <span className="break-words text-xs font-semibold">
                            {format(updatedAt, locale) || updatedAt}
                        </span>
                    </div>
                </div>
            )}
        </div>
    );
}
