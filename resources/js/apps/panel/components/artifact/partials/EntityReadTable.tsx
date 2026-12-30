import { Link } from '@inertiajs/react';
import type { ColumnDef } from '@tanstack/react-table';
import { useMemo } from 'react';
import { Badge } from '@/components/ui/badge';
import { Checkbox } from '@/components/ui/checkbox';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';
import { format, since } from '@/lib/time';
import { DataTable } from '../DataTable';
import { DataTableColumnHeader } from '../datatable/DataTableColumnHeader';
import { EntityDestroyDialog } from './EntityDestroyDialog';
import { EntityShowDialog } from './EntityShowDialog';
import { EntityUpdateDialog } from './EntityUpdateDialog';

type RecordItem = Record<string, unknown>;

export interface EntityReadTableProps {
    artifact: string;
    entity: string;
    rows: RecordItem[];
    baseUrl?: string;
    /** Explicit ordered column keys matching the entity's column specification. */
    columnKeys?: string[];
}

/**
 * Reusable interactive entity table partial with row selection, localized Arabic/English
 * column headers, `DataTableColumnHeader` sorting/visibility menus, outline status badges,
 * formatted timestamps, and centered Show / Update / Destroy modal dialogs.
 */
export function EntityReadTable({
    artifact,
    entity,
    rows,
    baseUrl,
    columnKeys,
}: EntityReadTableProps) {
    const { t, locale } = useLocale();

    const columns = useMemo<ColumnDef<RecordItem, unknown>[]>(() => {
        const resolveColumnLabel = (key: string): string => {
            if (key === 'active') {
                return t('statuses.status');
            }

            const scoped = `${artifact}::${entity}.attributes.${key}.label`;
            const scopedVal = t(scoped);
            if (scopedVal !== scoped && scopedVal !== '') {
                return scopedVal;
            }

            const generic = `attributes.${key}.label`;
            const genericVal = t(generic);
            if (genericVal !== generic && genericVal !== '') {
                return genericVal;
            }

            if (key === 'id') {
                const idLabel = t('attributes.id');
                return idLabel !== 'attributes.id' ? idLabel : '#';
            }

            return key.replaceAll('_', ' ');
        };

        // Use explicit columnKeys when supplied; otherwise derive all row keys except internal/created/deleted, keeping updated_at last.
        let keys: string[];
        if (columnKeys && columnKeys.length > 0) {
            keys = columnKeys;
        } else if (rows[0]) {
            const derived = Object.keys(rows[0]).filter(
                (k) =>
                    !k.startsWith('_') &&
                    k !== 'translations' &&
                    k !== 'created_at' &&
                    k !== 'deleted_at' &&
                    k !== 'updated_at',
            );
            keys = 'updated_at' in rows[0] ? [...derived, 'updated_at'] : derived;
        } else {
            keys = ['id', 'code', 'name', 'active', 'updated_at'];
        }

        const selectColumn: ColumnDef<RecordItem, unknown> = {
            id: 'select',
            enableSorting: false,
            enableHiding: false,
            meta: {
                title: '#',
                searchable: false,
                filterable: false,
            },
            header: ({ table }) => (
                <Checkbox
                    checked={
                        table.getIsAllPageRowsSelected() ||
                        (table.getIsSomePageRowsSelected() && 'indeterminate')
                    }
                    onCheckedChange={(value) =>
                        table.toggleAllPageRowsSelected(!!value)
                    }
                    className="translate-y-0.5"
                    aria-label="Select all"
                />
            ),
            cell: ({ row }) => (
                <Checkbox
                    checked={row.getIsSelected()}
                    onCheckedChange={(value) => row.toggleSelected(!!value)}
                    className="translate-y-0.5"
                    aria-label="Select row"
                />
            ),
        };

        const dataCols: ColumnDef<RecordItem, unknown>[] = keys.map((key) => {
            const title = resolveColumnLabel(key);
            const isActiveFlag = key === 'active';
            const isNameColumn = key === 'name';

            return {
                accessorKey: key,
                enableSorting: !isActiveFlag,
                meta: {
                    title,
                    searchable: !isActiveFlag && key !== 'updated_at',
                    filterable: isActiveFlag,
                    filterOptions: isActiveFlag
                        ? [
                              {
                                  label: t('statuses.activation.active'),
                                  value: 'true',
                              },
                              {
                                  label: t('statuses.activation.inactive'),
                                  value: 'false',
                              },
                          ]
                        : undefined,
                },
                filterFn: isActiveFlag
                    ? (row, columnId, filterValue) => {
                          if (
                              !Array.isArray(filterValue) ||
                              filterValue.length === 0
                          ) {
                              return true;
                          }
                          return filterValue.includes(
                              String(row.getValue(columnId)),
                          );
                      }
                    : undefined,
                header: ({ column }) => (
                    <DataTableColumnHeader column={column} title={title} />
                ),
                cell: ({ getValue, row }) => {
                    const value = getValue();
                    const rowId = toDisplayString(
                        row.original.id ?? row.original.code,
                    );
                    const recordUrl =
                        baseUrl && rowId
                            ? `${baseUrl.replace(/\/$/, '')}/${rowId}`
                            : undefined;

                    if (isNameColumn) {
                        const displayName =
                            value !== null &&
                            value !== undefined &&
                            value !== ''
                                ? toDisplayString(value)
                                : rowId || '—';

                        return recordUrl ? (
                            <Link
                                href={recordUrl}
                                className="font-medium text-primary hover:underline"
                            >
                                {displayName}
                            </Link>
                        ) : (
                            <span className="font-medium">{displayName}</span>
                        );
                    }

                    if (value === null || value === undefined || value === '') {
                        return '—';
                    }

                    if (isActiveFlag && typeof value === 'boolean') {
                        return (
                            <Badge variant="outline">
                                {value
                                    ? t('statuses.activation.active')
                                    : t('statuses.activation.inactive')}
                            </Badge>
                        );
                    }

                    if (typeof value === 'boolean') {
                        return (
                            <Badge variant="outline">
                                {value
                                    ? t('statuses.activation.active')
                                    : t('statuses.activation.inactive')}
                            </Badge>
                        );
                    }

                    if (key === 'updated_at' && typeof value === 'string') {
                        return (
                            <div className="flex flex-col">
                                <span className="text-xs font-medium">
                                    {since(value, locale)}
                                </span>
                                <span className="text-[10px] text-muted-foreground">
                                    {format(value, locale) || value}
                                </span>
                            </div>
                        );
                    }

                    return toDisplayString(value);
                },
            };
        });

        const actionsColumn: ColumnDef<RecordItem, unknown> = {
            id: 'actions',
            enableSorting: false,
            enableHiding: false,
            meta: { title: t('actions.label') },
            header: () => (
                <div className="text-center text-sm font-medium text-foreground">
                    {t('actions.label')}
                </div>
            ),
            cell: ({ row }) => {
                const id = toDisplayString(
                    row.original.id ?? row.original.code,
                );
                const url =
                    baseUrl && id
                        ? `${baseUrl.replace(/\/$/, '')}/${id}`
                        : undefined;

                return (
                    <div className="flex items-center justify-center gap-2">
                        <EntityShowDialog
                            artifact={artifact}
                            entity={entity}
                            record={row.original}
                            showHref={url}
                            asIcon
                            footerActions={
                                <>
                                    <EntityUpdateDialog
                                        artifact={artifact}
                                        entity={entity}
                                        record={row.original}
                                        submitUrl={url}
                                        asIcon={false}
                                    />
                                    {url && (
                                        <EntityDestroyDialog
                                            href={url}
                                            asIcon={false}
                                        />
                                    )}
                                </>
                            }
                        />
                        <EntityUpdateDialog
                            artifact={artifact}
                            entity={entity}
                            record={row.original}
                            submitUrl={url}
                            asIcon
                        />
                        {url && <EntityDestroyDialog href={url} asIcon />}
                    </div>
                );
            },
        };

        return [selectColumn, ...dataCols, actionsColumn];
    }, [artifact, baseUrl, columnKeys, entity, locale, rows, t]);

    return <DataTable data={rows} columns={columns} />;
}
