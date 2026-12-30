import type { Table } from '@tanstack/react-table';
import { CaseSensitive, Search, X } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { useLocale } from '@/hooks/use-locale';

export const GLOBAL_SEARCH_SCOPE = '__all__';

export interface DataTableColumnMeta {
    title?: string;
    searchable?: boolean;
    filterable?: boolean;
    filterOptions?: Array<{ label: string; value: string }>;
}

export interface DataTableToolbarSearchProps<TData> {
    /** TanStack Table instance. */
    table: Table<TData>;
    /** Active search query string. */
    query: string;
    /** Active search scope (`__all__` or a column id). */
    scope: string;
    /** Whether search matching is case-sensitive. */
    caseSensitive: boolean;
    /** Callback invoked when search query changes. */
    onQueryChange: (value: string) => void;
    /** Callback invoked when search scope changes. */
    onScopeChange: (scope: string) => void;
    /** Callback invoked when case sensitivity toggles. */
    onCaseSensitiveChange: (next: boolean) => void;
    /** Optional placeholder override for global search mode. */
    searchPlaceholder?: string;
}

/**
 * Smart per-column search bar matching Vue's `DataTableToolbarSearch.vue`.
 * All styling lives in `resources/css/components/datatable.css`.
 */
export function DataTableToolbarSearch<TData>({
    table,
    query,
    scope,
    caseSensitive,
    onQueryChange,
    onScopeChange,
    onCaseSensitiveChange,
    searchPlaceholder,
}: DataTableToolbarSearchProps<TData>) {
    const { t, dir } = useLocale();

    const searchableColumns = table
        .getAllLeafColumns()
        .filter((column) => {
            const meta = column.columnDef.meta as
                | DataTableColumnMeta
                | undefined;
            if (column.id === 'actions') {
                return false;
            }
            return meta?.searchable !== false;
        })
        .map((column) => {
            const meta = column.columnDef.meta as
                | DataTableColumnMeta
                | undefined;
            const label =
                meta?.title ??
                (typeof column.columnDef.header === 'string'
                    ? column.columnDef.header
                    : column.id);
            return { id: column.id, label };
        });

    const activeColumnLabel =
        scope === GLOBAL_SEARCH_SCOPE
            ? null
            : (searchableColumns.find((col) => col.id === scope)?.label ??
              null);

    const placeholder =
        searchPlaceholder ??
        (scope === GLOBAL_SEARCH_SCOPE
            ? t('table.search_placeholder_global')
            : activeColumnLabel
              ? t('table.search_placeholder_column', {
                    column: activeColumnLabel,
                })
              : t('table.search_placeholder'));

    const caseTooltip = caseSensitive
        ? t('table.search_case_sensitive')
        : t('table.search_case_insensitive');

    return (
        <div className="dt-search-group" dir={dir}>
            {searchableColumns.length > 0 && (
                <Select value={scope} onValueChange={onScopeChange}>
                    <SelectTrigger
                        className="dt-search-scope h-9 w-full shrink-0 phone:w-[11rem] tablet:w-[12rem]"
                        aria-label={t('table.search_scope')}
                    >
                        <SelectValue placeholder={t('table.search_all_columns')} />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value={GLOBAL_SEARCH_SCOPE}>
                            {t('table.search_all_columns')}
                        </SelectItem>
                        {searchableColumns.map((col) => (
                            <SelectItem key={col.id} value={col.id}>
                                {col.label}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
            )}

            <div className="dt-search-field">
                <Search className="dt-search-icon" aria-hidden="true" />
                <Input
                    value={query}
                    onChange={(event) => onQueryChange(event.target.value)}
                    placeholder={placeholder}
                    className={
                        query
                            ? 'dt-search-input-filled h-9 ps-9 pe-[4.25rem]'
                            : 'dt-search-input h-9 ps-9 pe-10'
                    }
                />

                <div className="dt-search-actions">
                    {query && (
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            className="dt-search-clear size-7 text-muted-foreground hover:text-foreground"
                            aria-label={t('actions.reset')}
                            onClick={() => onQueryChange('')}
                        >
                            <X className="size-3.5" />
                        </Button>
                    )}

                    <TooltipProvider delayDuration={0}>
                        <Tooltip>
                            <TooltipTrigger asChild>
                                <Button
                                    type="button"
                                    variant={caseSensitive ? 'secondary' : 'ghost'}
                                    size="icon"
                                    className={
                                        caseSensitive
                                            ? 'dt-search-case-active size-7 bg-primary/15 text-primary hover:bg-primary/20'
                                            : 'dt-search-case size-7 text-muted-foreground hover:text-foreground'
                                    }
                                    aria-label={caseTooltip}
                                    aria-pressed={caseSensitive}
                                    onClick={() =>
                                        onCaseSensitiveChange(!caseSensitive)
                                    }
                                >
                                    <CaseSensitive className="size-4" />
                                </Button>
                            </TooltipTrigger>
                            <TooltipContent>
                                <p>{caseTooltip}</p>
                            </TooltipContent>
                        </Tooltip>
                    </TooltipProvider>
                </div>
            </div>
        </div>
    );
}
