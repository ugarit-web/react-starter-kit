import type { Table } from '@tanstack/react-table';
import { ListFilter, X } from 'lucide-react';
import { useState } from 'react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Separator } from '@/components/ui/separator';
import { useLocale } from '@/hooks/use-locale';
import type { DataTableColumnMeta } from './DataTableToolbarSearch';

export interface DataTableFilterSortTriggerProps<TData> {
    /** TanStack Table instance. */
    table: Table<TData>;
}

/**
 * Filter & sort Popover panel matching Vue's `DataTableFilterSortTrigger.vue`
 * and `DataTableFilterSortPanel.vue`. All styling lives in `datatable.css`.
 */
export function DataTableFilterSortTrigger<TData>({
    table,
}: DataTableFilterSortTriggerProps<TData>) {
    const { t, dir } = useLocale();
    const [open, setOpen] = useState(false);

    const sortableColumns = table
        .getAllLeafColumns()
        .filter((column) => column.getCanSort())
        .map((column) => {
            const meta = column.columnDef.meta as
                | DataTableColumnMeta
                | undefined;
            return {
                id: column.id,
                label:
                    meta?.title ??
                    (typeof column.columnDef.header === 'string'
                        ? column.columnDef.header
                        : column.id),
            };
        });

    const filterableColumns = table
        .getAllLeafColumns()
        .filter((column) => {
            const meta = column.columnDef.meta as
                | DataTableColumnMeta
                | undefined;
            return (
                meta?.filterable === true &&
                Array.isArray(meta.filterOptions) &&
                meta.filterOptions.length > 0
            );
        });

    if (sortableColumns.length === 0 && filterableColumns.length === 0) {
        return null;
    }

    const activeSort = table.getState().sorting[0];
    const activeFilterCount = filterableColumns.reduce((acc, column) => {
        const value = column.getFilterValue();
        return acc + (Array.isArray(value) ? value.length : value ? 1 : 0);
    }, 0);
    const totalActive = activeFilterCount + (activeSort ? 1 : 0);

    const handleReset = () => {
        table.resetSorting();
        for (const column of filterableColumns) {
            column.setFilterValue(undefined);
        }
    };

    const toggleFacetValue = (
        columnId: string,
        optionValue: string,
        checked: boolean,
    ) => {
        const column = table.getColumn(columnId);
        if (!column) {
            return;
        }
        const current = Array.isArray(column.getFilterValue())
            ? (column.getFilterValue() as string[])
            : [];
        const next = checked
            ? [...new Set([...current, optionValue])]
            : current.filter((item) => item !== optionValue);
        column.setFilterValue(next.length > 0 ? next : undefined);
    };

    return (
        <Popover open={open} onOpenChange={setOpen}>
            <PopoverTrigger asChild>
                <Button
                    type="button"
                    variant="outline"
                    className="dt-trigger-btn h-9 gap-2"
                    aria-expanded={open}
                >
                    <span className="dt-trigger-label me-4">
                        {t('table.filter_and_sort')}
                    </span>
                    <ListFilter className="size-5" aria-hidden="true" />
                    {totalActive > 0 && (
                        <Badge variant="secondary" className="dt-trigger-badge">
                            {totalActive}
                        </Badge>
                    )}
                </Button>
            </PopoverTrigger>

            <PopoverContent
                dir={dir}
                align="end"
                sideOffset={8}
                className="dt-popover-panel"
            >
                <div className="dt-panel-header">
                    <p className="dt-panel-title">
                        {t('table.filter_and_sort')}
                    </p>
                    <p className="dt-panel-description">
                        {t('table.filters_description')}
                    </p>
                </div>

                <div className="dt-panel-body">
                    {sortableColumns.length > 0 && (
                        <section className="dt-section">
                            <div className="dt-section-header">
                                <h3 className="dt-section-title">
                                    {t('table.sort')}
                                </h3>
                                {activeSort && (
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="sm"
                                        className="dt-clear-sort-btn h-7 gap-1 px-2 text-xs text-muted-foreground"
                                        onClick={() => table.resetSorting()}
                                    >
                                        <X className="size-3.5" />
                                        {t('table.clear_sort')}
                                    </Button>
                                )}
                            </div>

                            <div className="dt-field-grid">
                                <div className="dt-field-group">
                                    <Label htmlFor="dt-sort-column">
                                        {t('table.sort_by')}
                                    </Label>
                                    <Select
                                        value={activeSort?.id ?? ''}
                                        onValueChange={(columnId) => {
                                            if (columnId) {
                                                table.setSorting([
                                                    {
                                                        id: columnId,
                                                        desc:
                                                            activeSort?.desc ??
                                                            false,
                                                    },
                                                ]);
                                            }
                                        }}
                                    >
                                        <SelectTrigger id="dt-sort-column">
                                            <SelectValue
                                                placeholder={t(
                                                    'table.choose_column',
                                                )}
                                            />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {sortableColumns.map((col) => (
                                                <SelectItem
                                                    key={col.id}
                                                    value={col.id}
                                                >
                                                    {col.label}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div className="dt-field-group">
                                    <Label htmlFor="dt-sort-direction">
                                        {t('table.sort_direction')}
                                    </Label>
                                    <Select
                                        disabled={!activeSort}
                                        value={
                                            activeSort?.desc ? 'desc' : 'asc'
                                        }
                                        onValueChange={(direction) => {
                                            if (activeSort) {
                                                table.setSorting([
                                                    {
                                                        id: activeSort.id,
                                                        desc:
                                                            direction === 'desc',
                                                    },
                                                ]);
                                            }
                                        }}
                                    >
                                        <SelectTrigger id="dt-sort-direction">
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="asc">
                                                {t('actions.asc')}
                                            </SelectItem>
                                            <SelectItem value="desc">
                                                {t('actions.desc')}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                            </div>
                        </section>
                    )}

                    {filterableColumns.length > 0 && (
                        <>
                            {sortableColumns.length > 0 && <Separator />}
                            <section className="dt-section">
                                <h3 className="dt-section-title">
                                    {t('table.filters')}
                                </h3>

                                {filterableColumns.map((column) => {
                                    const meta = column.columnDef
                                        .meta as DataTableColumnMeta;
                                    const selected = Array.isArray(
                                        column.getFilterValue(),
                                    )
                                        ? (column.getFilterValue() as string[])
                                        : [];
                                    const facets = column.getFacetedUniqueValues();

                                    return (
                                        <div
                                            key={column.id}
                                            className="dt-field-group"
                                        >
                                            <Label className="dt-facet-label">
                                                {meta.title ?? column.id}
                                            </Label>
                                            <div className="dt-field-group">
                                                {meta.filterOptions?.map(
                                                    (opt) => {
                                                        const id = `dt-filter-${column.id}-${opt.value}`;
                                                        const isChecked =
                                                            selected.includes(
                                                                opt.value,
                                                            );
                                                        const count =
                                                            facets.get(
                                                                opt.value ===
                                                                    'true'
                                                                    ? true
                                                                    : opt.value ===
                                                                        'false'
                                                                      ? false
                                                                      : opt.value,
                                                            ) ?? 0;

                                                        return (
                                                            <div
                                                                key={opt.value}
                                                                className="dt-facet-row"
                                                            >
                                                                <div className="dt-facet-option">
                                                                    <Checkbox
                                                                        id={id}
                                                                        checked={
                                                                            isChecked
                                                                        }
                                                                        onCheckedChange={(
                                                                            checked,
                                                                        ) =>
                                                                            toggleFacetValue(
                                                                                column.id,
                                                                                opt.value,
                                                                                checked ===
                                                                                    true,
                                                                            )
                                                                        }
                                                                    />
                                                                    <Label
                                                                        htmlFor={
                                                                            id
                                                                        }
                                                                        className="cursor-pointer font-normal"
                                                                    >
                                                                        {
                                                                            opt.label
                                                                        }
                                                                    </Label>
                                                                </div>
                                                                <span className="dt-facet-count">
                                                                    {count}
                                                                </span>
                                                            </div>
                                                        );
                                                    },
                                                )}
                                            </div>
                                        </div>
                                    );
                                })}
                            </section>
                        </>
                    )}
                </div>

                <div className="dt-panel-footer">
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        className="dt-panel-action-btn h-8"
                        disabled={totalActive === 0}
                        onClick={handleReset}
                    >
                        {t('actions.reset')}
                    </Button>
                    <Button
                        type="button"
                        size="sm"
                        className="dt-panel-action-btn h-8"
                        onClick={() => setOpen(false)}
                    >
                        {t('actions.close')}
                    </Button>
                </div>
            </PopoverContent>
        </Popover>
    );
}
