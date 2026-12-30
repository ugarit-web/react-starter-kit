import type { Table } from '@tanstack/react-table';
import { Columns3 } from 'lucide-react';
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
import { useLocale } from '@/hooks/use-locale';

interface ColumnMetaWithTitle {
    title?: string;
}

export interface DataTableColumnVisibilityProps<TData> {
    /** TanStack Table instance. */
    table: Table<TData>;
}

/**
 * Column visibility Popover panel matching Vue's `DataTableColumnVisibility.vue`.
 * All styling lives in `resources/css/components/datatable.css`.
 */
export function DataTableColumnVisibility<TData>({
    table,
}: DataTableColumnVisibilityProps<TData>) {
    const { t, dir } = useLocale();
    const [open, setOpen] = useState(false);

    const hideableColumns = table
        .getAllLeafColumns()
        .filter((column) => column.getCanHide());

    if (hideableColumns.length === 0) {
        return null;
    }

    const visibleCount = hideableColumns.filter((c) => c.getIsVisible()).length;
    const hiddenCount = hideableColumns.length - visibleCount;

    const showAll = () => {
        for (const column of hideableColumns) {
            column.toggleVisibility(true);
        }
    };

    return (
        <Popover open={open} onOpenChange={setOpen}>
            <PopoverTrigger asChild>
                <Button
                    type="button"
                    variant="outline"
                    className="dt-trigger-btn h-9 gap-2"
                    aria-expanded={open}
                    aria-label={t('table.show_hide_columns')}
                >
                    <span className="dt-trigger-label me-4">
                        {t('table.show_hide_columns')}
                    </span>
                    <Columns3 className="size-5" aria-hidden="true" />
                    {hiddenCount > 0 && (
                        <Badge variant="secondary" className="dt-trigger-badge">
                            {visibleCount}/{hideableColumns.length}
                        </Badge>
                    )}
                </Button>
            </PopoverTrigger>

            <PopoverContent
                dir={dir}
                align="end"
                sideOffset={8}
                className="dt-columns-panel"
            >
                <div className="dt-panel-header">
                    <p className="dt-panel-title">
                        {t('table.show_hide_columns')}
                    </p>
                    <p className="dt-panel-description">
                        {t('table.columns_description')}
                    </p>
                </div>

                <div className="dt-columns-body">
                    {hideableColumns.map((column) => {
                        const meta = column.columnDef.meta as
                            | ColumnMetaWithTitle
                            | undefined;
                        const label =
                            meta?.title ??
                            (typeof column.columnDef.header === 'string'
                                ? column.columnDef.header
                                : column.id);
                        const id = `dt-col-${column.id}`;

                        return (
                            <div key={column.id} className="dt-column-row">
                                <Checkbox
                                    id={id}
                                    checked={column.getIsVisible()}
                                    onCheckedChange={(checked) =>
                                        column.toggleVisibility(
                                            checked === true,
                                        )
                                    }
                                />
                                <Label
                                    htmlFor={id}
                                    className="cursor-pointer font-normal"
                                >
                                    {label}
                                </Label>
                            </div>
                        );
                    })}
                </div>

                <div className="dt-panel-footer">
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        className="dt-panel-action-btn h-8"
                        disabled={hiddenCount === 0}
                        onClick={showAll}
                    >
                        {t('table.show_all_columns')}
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
