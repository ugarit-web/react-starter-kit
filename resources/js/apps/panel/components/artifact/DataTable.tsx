import {
    flexRender,
    getCoreRowModel,
    getFacetedRowModel,
    getFacetedUniqueValues,
    getFilteredRowModel,
    getPaginationRowModel,
    getSortedRowModel,
    useReactTable,
    type ColumnDef,
    type ColumnFiltersState,
    type FilterFn,
    type Row,
    type RowSelectionState,
    type SortingState,
    type VisibilityState,
} from '@tanstack/react-table';
import { useMemo, useState } from 'react';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';
import { DataTablePagination } from './datatable/DataTablePagination';
import { DataTableToolbar } from './datatable/DataTableToolbar';
import { GLOBAL_SEARCH_SCOPE } from './datatable/DataTableToolbarSearch';

export type TableDataInput<TData> =
    | TData[]
    | {
          data: TData[];
          meta?: Record<string, unknown>;
      };

/**
 * Accept either a plain row array or a backend API collection `{ data, meta }`.
 */
function resolveTableData<TData>(
    input: TableDataInput<TData> | undefined | null,
): TData[] {
    if (Array.isArray(input)) {
        return input;
    }

    if (
        input !== null &&
        input !== undefined &&
        typeof input === 'object' &&
        Array.isArray(input.data)
    ) {
        return input.data;
    }

    return [];
}

/**
 * Match a candidate cell value against a query string with optional case sensitivity.
 */
function matchesQuery(
    value: unknown,
    query: string,
    caseSensitive: boolean,
): boolean {
    if (value === null || value === undefined) {
        return false;
    }

    const haystack = toDisplayString(value);

    return caseSensitive
        ? haystack.includes(query)
        : haystack.toLowerCase().includes(query.toLowerCase());
}

export interface DataTableProps<TData extends Record<string, unknown>> {
    /** Row array or `{ data, meta }` collection envelope. */
    data: TableDataInput<TData>;
    /** TanStack React Table column definitions. */
    columns: ColumnDef<TData, unknown>[];
    /** Optional placeholder override for the toolbar search box. */
    searchPlaceholder?: string;
    /** Optional row click handler. */
    onRowClick?: (row: Row<TData>) => void;
}

/**
 * Full-featured TanStack React Table wrapper matching Vue's `DataTable.vue`:
 * shared `.dt-*` CSS layer, smart scoped & case-sensitive search,
 * filter/sort side sheet, column visibility, row selection, faceted row models,
 * and responsive RTL-aware pagination.
 */
export function DataTable<TData extends Record<string, unknown>>({
    data,
    columns,
    searchPlaceholder,
    onRowClick,
}: DataTableProps<TData>) {
    const { t } = useLocale();
    const rows = useMemo(() => resolveTableData(data), [data]);

    const [sorting, setSorting] = useState<SortingState>([]);
    const [columnFilters, setColumnFilters] = useState<ColumnFiltersState>([]);
    const [columnVisibility, setColumnVisibility] = useState<VisibilityState>({});
    const [rowSelection, setRowSelection] = useState<RowSelectionState>({});
    const [searchQuery, setSearchQuery] = useState('');
    const [searchScope, setSearchScope] = useState(GLOBAL_SEARCH_SCOPE);
    const [caseSensitive, setCaseSensitive] = useState(false);

    const globalFilterFn = useMemo<FilterFn<TData>>(
        () => (row, _columnId, filterValue) => {
            const payload = filterValue as {
                query?: string;
                scope?: string;
                caseSensitive?: boolean;
            };
            const q = (payload?.query ?? '').trim();
            if (!q) {
                return true;
            }
            const cs = Boolean(payload?.caseSensitive);
            const activeScope = payload?.scope ?? GLOBAL_SEARCH_SCOPE;

            if (activeScope !== GLOBAL_SEARCH_SCOPE) {
                return matchesQuery(row.getValue(activeScope), q, cs);
            }

            return row
                .getAllCells()
                .some((cell) => matchesQuery(cell.getValue(), q, cs));
        },
        [],
    );

    const globalFilterState = useMemo(
        () => ({ query: searchQuery, scope: searchScope, caseSensitive }),
        [searchQuery, searchScope, caseSensitive],
    );

    const table = useReactTable({
        data: rows,
        columns,
        state: {
            sorting,
            columnFilters,
            columnVisibility,
            rowSelection,
            globalFilter: globalFilterState,
        },
        enableRowSelection: true,
        enableGlobalFilter: true,
        globalFilterFn,
        onSortingChange: setSorting,
        onColumnFiltersChange: setColumnFilters,
        onColumnVisibilityChange: setColumnVisibility,
        onRowSelectionChange: setRowSelection,
        getCoreRowModel: getCoreRowModel(),
        getFilteredRowModel: getFilteredRowModel(),
        getPaginationRowModel: getPaginationRowModel(),
        getSortedRowModel: getSortedRowModel(),
        getFacetedRowModel: getFacetedRowModel(),
        getFacetedUniqueValues: getFacetedUniqueValues(),
    });

    return (
        <div className="dt-root">
            <DataTableToolbar
                table={table}
                query={searchQuery}
                scope={searchScope}
                caseSensitive={caseSensitive}
                onQueryChange={setSearchQuery}
                onScopeChange={setSearchScope}
                onCaseSensitiveChange={setCaseSensitive}
                searchPlaceholder={searchPlaceholder}
            />

            <div className="dt-surface">
                <Table>
                    <TableHeader>
                        {table.getHeaderGroups().map((headerGroup) => (
                            <TableRow key={headerGroup.id}>
                                {headerGroup.headers.map((header) => (
                                    <TableHead key={header.id}>
                                        {header.isPlaceholder
                                            ? null
                                            : flexRender(
                                                  header.column.columnDef
                                                      .header,
                                                  header.getContext(),
                                              )}
                                    </TableHead>
                                ))}
                            </TableRow>
                        ))}
                    </TableHeader>
                    <TableBody>
                        {table.getRowModel().rows.length === 0 ? (
                            <TableRow>
                                <TableCell
                                    colSpan={Math.max(
                                        table.getAllLeafColumns().length,
                                        1,
                                    )}
                                    className="dt-empty"
                                >
                                    {t('table.no_results')}
                                </TableCell>
                            </TableRow>
                        ) : (
                            table.getRowModel().rows.map((row) => (
                                <TableRow
                                    key={row.id}
                                    data-state={
                                        row.getIsSelected()
                                            ? 'selected'
                                            : undefined
                                    }
                                    className={
                                        onRowClick
                                            ? 'cursor-pointer'
                                            : undefined
                                    }
                                    onClick={
                                        onRowClick
                                            ? () => onRowClick(row)
                                            : undefined
                                    }
                                >
                                    {row.getVisibleCells().map((cell) => (
                                        <TableCell key={cell.id}>
                                            {flexRender(
                                                cell.column.columnDef.cell,
                                                cell.getContext(),
                                            )}
                                        </TableCell>
                                    ))}
                                </TableRow>
                            ))
                        )}
                    </TableBody>
                </Table>
            </div>

            <DataTablePagination table={table} />
        </div>
    );
}
