import type { ColumnDef } from '@tanstack/react-table';
import { useMemo } from 'react';
import { Badge } from '@/components/ui/badge';
import { useLocale } from '@/hooks/use-locale';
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
}

/**
 * Reusable interactive entity table partial with localized Arabic/English column headers,
 * `DataTableColumnHeader` sorting/visibility menus, status badges, formatted timestamps,
 * and Show / Update / Destroy modal dialogs.
 */
export function EntityReadTable({
    artifact,
    entity,
    rows,
    baseUrl,
}: EntityReadTableProps) {
    const { t, locale } = useLocale();

    const columns = useMemo<ColumnDef<RecordItem, unknown>[]>(() => {
        const resolveColumnLabel = (key: string): string => {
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

        const first = rows[0];
        const keys = first
            ? Object.keys(first)
                  .filter(
                      (k) =>
                          !k.startsWith('_') &&
                          k !== 'translations' &&
                          k !== 'deleted_at' &&
                          k !== 'updated_at',
                  )
                  .slice(0, 6)
            : ['id', 'code', 'name', 'active'];

        const cols: ColumnDef<RecordItem, unknown>[] = keys.map((key) => {
            const title = resolveColumnLabel(key);
            const isActiveFlag = key === 'active';
            return {
                accessorKey: key,
                meta: {
                    title,
                    searchable: !isActiveFlag,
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
                cell: ({ getValue }) => {
                    const value = getValue();
                    if (value === null || value === undefined || value === '') {
                        return '—';
                    }
                    if (typeof value === 'boolean') {
                        return (
                            <Badge variant={value ? 'default' : 'secondary'}>
                                {value
                                    ? t('statuses.activation.active')
                                    : t('statuses.activation.inactive')}
                            </Badge>
                        );
                    }
                    if (
                        (key === 'created_at' || key === 'updated_at') &&
                        typeof value === 'string'
                    ) {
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
                    if (typeof value === 'object') {
                        const obj = value as Record<string, unknown>;
                        return String(
                            obj.name ?? obj.title ?? obj.code ?? JSON.stringify(obj),
                        );
                    }
                    return String(value);
                },
            };
        });

        cols.push({
            id: 'actions',
            enableSorting: false,
            enableHiding: false,
            meta: { title: t('actions.label') },
            header: () => (
                <div className="text-end text-sm font-medium text-foreground">
                    {t('actions.label')}
                </div>
            ),
            cell: ({ row }) => {
                const id = String(row.original.id ?? row.original.code ?? '');
                const url =
                    baseUrl && id
                        ? `${baseUrl.replace(/\/$/, '')}/${id}`
                        : undefined;

                return (
                    <div className="flex items-center justify-end gap-1.5">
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
        });

        return cols;
    }, [artifact, baseUrl, entity, locale, rows, t]);

    return <DataTable data={rows} columns={columns} />;
}
