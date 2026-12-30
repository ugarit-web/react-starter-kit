import type { Table } from '@tanstack/react-table';
import {
    ChevronLeft,
    ChevronRight,
    ChevronsLeft,
    ChevronsRight,
} from 'lucide-react';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useLocale } from '@/hooks/use-locale';

export interface DataTablePaginationProps<TData> {
    /** TanStack Table instance. */
    table: Table<TData>;
}

const PAGE_SIZES = [10, 20, 30, 40, 50];

/**
 * Full-featured pagination bar matching Vue's `DataTablePagination.vue`.
 * All styling lives in `resources/css/components/datatable.css`.
 */
export function DataTablePagination<TData>({
    table,
}: DataTablePaginationProps<TData>) {
    const { t } = useLocale();
    const { pageIndex, pageSize } = table.getState().pagination;
    const totalPages = Math.max(table.getPageCount(), 1);
    const selectedCount = table.getFilteredSelectedRowModel().rows.length;
    const totalCount = table.getFilteredRowModel().rows.length;

    const selectedLabel = t('table.selected_rows', {
        count: selectedCount,
        total: totalCount,
    });

    return (
        <div className="dt-pagination" data-slot="data-table-pagination">
            <div className="dt-pagination-summary">
                {selectedLabel !== 'table.selected_rows'
                    ? selectedLabel
                    : `${selectedCount} / ${totalCount}`}
            </div>

            <div className="dt-pagination-controls">
                <div className="dt-pagination-group">
                    <p className="dt-pagination-label">
                        {t('pagination.rows_per_page')}
                    </p>
                    <Select
                        value={`${pageSize}`}
                        onValueChange={(value) => table.setPageSize(Number(value))}
                    >
                        <SelectTrigger className="dt-pagination-select h-8 w-[70px]">
                            <SelectValue placeholder={`${pageSize}`} />
                        </SelectTrigger>
                        <SelectContent side="top">
                            {PAGE_SIZES.map((size) => (
                                <SelectItem key={size} value={`${size}`}>
                                    {size}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </div>

                <div className="dt-pagination-group">
                    <div className="dt-pagination-info">
                        {t('pagination.page_info', {
                            current: pageIndex + 1,
                            total: totalPages,
                        })}
                    </div>

                    <div className="dt-pagination-buttons">
                        <Button
                            type="button"
                            variant="outline"
                            className="dt-pagination-btn-edge hidden size-8 p-0 lg:flex"
                            disabled={!table.getCanPreviousPage()}
                            onClick={() => table.setPageIndex(0)}
                        >
                            <span className="sr-only">
                                {t('pagination.first')}
                            </span>
                            <ChevronsLeft className="dt-pagination-icon" />
                        </Button>
                        <Button
                            type="button"
                            variant="outline"
                            className="dt-pagination-btn size-8 p-0"
                            disabled={!table.getCanPreviousPage()}
                            onClick={() => table.previousPage()}
                        >
                            <span className="sr-only">
                                {t('pagination.previous')}
                            </span>
                            <ChevronLeft className="dt-pagination-icon" />
                        </Button>
                        <Button
                            type="button"
                            variant="outline"
                            className="dt-pagination-btn size-8 p-0"
                            disabled={!table.getCanNextPage()}
                            onClick={() => table.nextPage()}
                        >
                            <span className="sr-only">
                                {t('pagination.next')}
                            </span>
                            <ChevronRight className="dt-pagination-icon" />
                        </Button>
                        <Button
                            type="button"
                            variant="outline"
                            className="dt-pagination-btn-edge hidden size-8 p-0 lg:flex"
                            disabled={!table.getCanNextPage()}
                            onClick={() => table.setPageIndex(totalPages - 1)}
                        >
                            <span className="sr-only">
                                {t('pagination.last')}
                            </span>
                            <ChevronsRight className="dt-pagination-icon" />
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    );
}
