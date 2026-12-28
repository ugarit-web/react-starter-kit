import type { Table } from '@tanstack/react-table';
import { DataTableColumnVisibility } from './DataTableColumnVisibility';
import { DataTableFilterSortTrigger } from './DataTableFilterSortTrigger';
import { DataTableToolbarSearch } from './DataTableToolbarSearch';

export interface DataTableToolbarProps<TData> {
    /** TanStack Table instance. */
    table: Table<TData>;
    /** Active search query value. */
    query: string;
    /** Active search scope (`__all__` or column id). */
    scope: string;
    /** Whether search matching is case-sensitive. */
    caseSensitive: boolean;
    /** Query updater. */
    onQueryChange: (value: string) => void;
    /** Scope updater. */
    onScopeChange: (scope: string) => void;
    /** Case-sensitivity updater. */
    onCaseSensitiveChange: (next: boolean) => void;
    /** Optional placeholder override for global search. */
    searchPlaceholder?: string;
}

/**
 * Responsive DataTable toolbar matching Vue's `DataTableToolbar.vue`:
 * smart scoped search bar on the start edge, filter/sort panel and column
 * visibility controls on the end edge.
 */
export function DataTableToolbar<TData>({
    table,
    query,
    scope,
    caseSensitive,
    onQueryChange,
    onScopeChange,
    onCaseSensitiveChange,
    searchPlaceholder,
}: DataTableToolbarProps<TData>) {
    return (
        <div className="dt-toolbar" data-slot="data-table-toolbar">
            <DataTableToolbarSearch
                table={table}
                query={query}
                scope={scope}
                caseSensitive={caseSensitive}
                onQueryChange={onQueryChange}
                onScopeChange={onScopeChange}
                onCaseSensitiveChange={onCaseSensitiveChange}
                searchPlaceholder={searchPlaceholder}
            />

            <div className="dt-toolbar-actions">
                <DataTableFilterSortTrigger table={table} />
                <DataTableColumnVisibility table={table} />
            </div>
        </div>
    );
}
